<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    // GET /api/playlists: só as playlists do usuário logado
    public function index(Request $request)
    {
        return response()->json($request->user()->playlists);
    }

    // POST /api/playlists: cria a playlist já com o user_id do dono do token
    public function store(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255']);

        $playlist = $request->user()->playlists()->create($data);

        return response()->json($playlist, 201);
    }

    // DELETE /api/playlists/{id}: a resposta do Spotify
    public function destroy(Request $request, int $id)
    {
        // Busca SÓ entre as playlists do usuário logado. De outro dono = 404.
        $playlist = $request->user()
            ->playlists()
            ->findOrFail($id);

        $playlist->delete();

        return response()->json(['message' => "Playlist {$id} excluída!"]);
    }
}