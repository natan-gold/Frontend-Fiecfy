<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlbumRequest;
use App\Http\Requests\UpdateAlbumRequest;
use App\Http\Resources\AlbumResource;
use App\Models\Albums;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AlbumsController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $request->query('search') ?? $request->query('q');

        $albums = Albums::with(['artist', 'songs'])
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->paginate(15);

        return AlbumResource::collection($albums);
    }

    public function store(StoreAlbumRequest $request): JsonResponse
    {
        $album = Albums::create($request->validated());
        $album->load(['artist', 'songs']);

        return (new AlbumResource($album))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): AlbumResource
    {
        $album = Albums::with(['artist', 'songs'])->findOrFail($id);

        return new AlbumResource($album);
    }

    public function update(UpdateAlbumRequest $request, int $id): AlbumResource
    {
        $album = Albums::findOrFail($id);
        $album->update($request->validated());
        $album->load(['artist', 'songs']);

        return new AlbumResource($album);
    }

    public function destroy(int $id): JsonResponse
    {
        $album = Albums::findOrFail($id);
        $album->delete();

        return response()->json(['message' => 'Álbum removido com sucesso'], 200);
    }
}
