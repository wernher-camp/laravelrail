<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    // GET todos los registros
    public function index() {
        return response()->json(Movie::all(), 200);
    }

    // GET por ID
    public function show($id) {
        $movie = Movie::find($id);
        if (!$movie) return response()->json(['message'=>'Película no encontrada'], 404);
        return response()->json($movie, 200);
    }
        // POST nuevo registro
    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'required|string',
            'year' => 'required|integer',
            'cover' => 'nullable|string|max:255'
        ]);
        $movie = Movie::create($validated);
        return response()->json([
            'message'=>'Película creada',
            'data'=>$movie
        ], 201);
    }

    //PUT modificar o actualziar registro
    public function modificar(Request $request, $id) {
        $movie = Movie::find($id);
        if (!$movie) {
            return response()->json(['message' => 'Película no encontrada'], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'synopsis' => 'sometimes|string',   
            'year' => 'sometimes|integer',
            'cover' => 'nullable|string|max:255'
        ]);

        $movie->update($validated);

        return response()->json([
            'message' => 'Película actualizada',
            'data' => $movie
        ], 200);
    }

        // DELETE para eliminar un regsitro
    public function eliminar($id) {
        $movie = Movie::find($id);
        if (!$movie) {
            return response()->json(['message' => 'Película no encontrada'], 404);
        }

        $movie->delete();

        return response()->json(['message' => 'Película eliminada'], 200);
    }

}
