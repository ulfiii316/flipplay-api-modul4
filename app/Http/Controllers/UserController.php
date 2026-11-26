<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;

class UserController extends Controller
{
    /**
     * GET /api/users
     */
    public function index()
    {
        return UserResource::collection(User::paginate(10));
    }

    /**
     * GET /api/users/{user}  -> user beserta koleksi medianya
     */
    public function show(User $user)
    {
        return new UserResource($user->load('media'));
    }

    /**
     * GET /api/users/{user}/collection  -> hanya daftar koleksi media user
     */
    public function collection(User $user)
    {
        return MediaResource::collection($user->media()->get());
    }

    /**
     * CUSTOM ACTION: POST /api/users/{user}/collection   body: { "media_id": 1 }
     * Menambahkan media ke koleksi pengguna (attach ke pivot).
     */
    public function addToCollection(AddToCollectionRequest $request, User $user)
    {
        $mediaId = $request->validated()['media_id'];

        // Cek duplikat -> 409 Conflict (sama seperti addToCollection() di Modul 3)
        if ($user->media()->where('media_id', $mediaId)->exists()) {
            return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
        }

        $user->media()->attach($mediaId);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi',
            'data' => new UserResource($user->load('media')),
        ], 201);
    }

    /**
     * CUSTOM ACTION: DELETE /api/users/{user}/collection/{media}
     * Menghapus media dari koleksi pengguna (detach dari pivot).
     */
    public function removeFromCollection(User $user, Media $media)
    {
        if (!$user->media()->where('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi pengguna'], 404);
        }

        $user->media()->detach($media->id);

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }
}
