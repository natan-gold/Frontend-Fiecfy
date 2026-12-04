<?php

namespace App\Http\Controllers;

use App\Http\Requests\PlaylistSongRequest;
use App\Http\Requests\StorePlaylistRequest;
use App\Http\Requests\UpdatePlaylistRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    // GET /api/playlists: só as playlists do usuário logado
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search') ?? $request->query('q');

        $playlists = $request->user()
            ->playlists()
            ->with('songs.album.artist')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->paginate(15);

        return response()->json($playlists, 200);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $playlist = $request->user()
            ->playlists()
            ->with('songs.album.artist')
            ->findOrFail($id);

        return response()->json($playlist, 200);
    }

    // POST /api/playlists: cria a playlist já com o user_id do dono do token
    public function store(StorePlaylistRequest $request): JsonResponse
    {
        $playlist = $request->user()->playlists()->create($request->validated());

        return response()->json($playlist, 201);
    }

    public function update(UpdatePlaylistRequest $request, int $id): JsonResponse
    {
        $playlist = $request->user()
            ->playlists()
            ->findOrFail($id);

        $playlist->update($request->validated());

        return response()->json($playlist, 200);
    }

    // DELETE /api/playlists/{id}
    public function destroy(Request $request, int $id): JsonResponse
    {
        // Busca SÓ entre as playlists do usuário logado. De outro dono = 404.
        $playlist = $request->user()
            ->playlists()
            ->findOrFail($id);

        $playlist->delete();

        return response()->json(['message' => "Playlist {$id} excluída!"], 200);
    }

    // POST /api/playlists/{id}/songs
    public function addSong(PlaylistSongRequest $request, int $id): JsonResponse
    {
        $playlist = $request->user()
            ->playlists()
            ->findOrFail($id);

        $playlist->songs()->syncWithoutDetaching([$request->validated('song_id')]);
        $playlist->load('songs.album.artist');

        return response()->json($playlist, 200);
    }

    // DELETE /api/playlists/{id}/songs/{songId}
    public function removeSong(Request $request, int $id, int $songId): JsonResponse
    {
        $playlist = $request->user()
            ->playlists()
            ->findOrFail($id);

        $playlist->songs()->detach($songId);
        $playlist->load('songs.album.artist');

        return response()->json($playlist, 200);
    }
}
