<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSongRequest;
use App\Http\Requests\UpdateSongRequest;
use App\Http\Resources\SongResource;
use App\Models\Songs;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MusicaController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $search = $request->query('search') ?? $request->query('q');

        $songs = Songs::with('album.artist')
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->paginate(15);

        return SongResource::collection($songs);
    }

    public function store(StoreSongRequest $request): JsonResponse
    {
        $song = Songs::create($request->validated());
        $song->load('album.artist');

        return (new SongResource($song))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): SongResource
    {
        $song = Songs::with('album.artist')->findOrFail($id);

        return new SongResource($song);
    }

    public function update(UpdateSongRequest $request, int $id): SongResource
    {
        $song = Songs::findOrFail($id);
        $song->update($request->validated());
        $song->load('album.artist');

        return new SongResource($song);
    }

    public function destroy(int $id): JsonResponse
    {
        $song = Songs::findOrFail($id);
        $song->delete();

        return response()->json(['message' => 'Música removida com sucesso'], 200);
    }
}
