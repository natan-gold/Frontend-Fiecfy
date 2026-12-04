<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSongRequest;
use App\Http\Requests\UpdateSongRequest;
use App\Models\Songs;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MusicaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search') ?? $request->query('q');

        $songs = Songs::with('album.artist')
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->paginate(15);

        return response()->json($songs, 200);
    }

    public function store(StoreSongRequest $request): JsonResponse
    {
        $song = Songs::create($request->validated());
        $song->load('album.artist');

        return response()->json($song, 201);
    }

    public function show(int $id): JsonResponse
    {
        $song = Songs::with('album.artist')->findOrFail($id);

        return response()->json($song, 200);
    }

    public function update(UpdateSongRequest $request, int $id): JsonResponse
    {
        $song = Songs::findOrFail($id);
        $song->update($request->validated());
        $song->load('album.artist');

        return response()->json($song, 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $song = Songs::findOrFail($id);
        $song->delete();

        return response()->json(['message' => 'Música removida com sucesso'], 200);
    }
}
