<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArtistRequest;
use App\Http\Requests\UpdateArtistRequest;
use App\Models\Artist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArtisaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search') ?? $request->query('q');

        $artists = Artist::with('albums')
            ->when($search, fn ($query) => $query->where('name', 'like', "%{$search}%"))
            ->paginate(15);

        return response()->json($artists, 200);
    }

    public function store(StoreArtistRequest $request): JsonResponse
    {
        $artist = Artist::create($request->validated());

        return response()->json($artist, 201);
    }

    public function show(int $id): JsonResponse
    {
        $artist = Artist::with('albums.songs')->findOrFail($id);

        return response()->json($artist, 200);
    }

    public function update(UpdateArtistRequest $request, int $id): JsonResponse
    {
        $artist = Artist::findOrFail($id);
        $artist->update($request->validated());

        return response()->json($artist, 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $artist = Artist::findOrFail($id);
        $artist->delete();

        return response()->json(['message' => 'Artista removido com sucesso'], 200);
    }
}
