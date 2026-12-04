<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlbumRequest;
use App\Http\Requests\UpdateAlbumRequest;
use App\Models\Albums;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AlbumsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search') ?? $request->query('q');

        $albums = Albums::with(['artist', 'songs'])
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->paginate(15);

        return response()->json($albums, 200);
    }

    public function store(StoreAlbumRequest $request): JsonResponse
    {
        $album = Albums::create($request->validated());
        $album->load(['artist', 'songs']);

        return response()->json($album, 201);
    }

    public function show(int $id): JsonResponse
    {
        $album = Albums::with(['artist', 'songs'])->findOrFail($id);

        return response()->json($album, 200);
    }

    public function update(UpdateAlbumRequest $request, int $id): JsonResponse
    {
        $album = Albums::findOrFail($id);
        $album->update($request->validated());
        $album->load(['artist', 'songs']);

        return response()->json($album, 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $album = Albums::findOrFail($id);
        $album->delete();

        return response()->json(['message' => 'Álbum removido com sucesso'], 200);
    }
}
