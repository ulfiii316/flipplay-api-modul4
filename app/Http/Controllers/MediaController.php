<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    /**
     * GET /api/media?search=inter&type=movie
     * Daftar media + filter judul (search) dan jenis (type), dengan pagination.
     */
    public function index(Request $request)
    {
        $media = Media::with('users')
            ->search($request->query('search'))
            ->when($request->query('type'), fn ($q, $type) => $q->where('type', $type))
            ->paginate(10);

        return MediaResource::collection($media);
    }

    /**
     * GET /api/media/{media}  -> detail media beserta pengguna yang mengoleksinya
     */
    public function show(Media $media)
    {
        return new MediaResource($media->load('users'));
    }

    /**
     * POST /api/media
     */
    public function store(StoreMediaRequest $request)
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    /**
     * PATCH /api/media/{media}
     */
    public function update(StoreMediaRequest $request, Media $media)
    {
        $media->update($request->validated());

        return new MediaResource($media->load('users'));
    }

    /**
     * DELETE /api/media/{media}
     */
    public function destroy(Media $media)
    {
        $media->delete(); // baris di pivot ikut terhapus (cascadeOnDelete)

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
