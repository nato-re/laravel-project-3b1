<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMusicRequest;
use App\Models\Music;
use Illuminate\Http\Request;

class MusicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $musics = Music::all();
        return view('musics.index', compact('musics'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('musics.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMusicRequest $request)
    {
        // Validação Inline
        $validated = $request->validate([
            'name' => 'string|required|max:255',
            'album' => 'string|required|max:255',
            'artista' => 'string|required|max:255',
            'duration_seconds' => 'integer|required|max:1000',
        ]);
        
        Music::create($request);
        return redirect('/musics');
    }

    /**
     * Display the specified resource.
     */
    public function show(Music $music)
    {
        return view('musics.show', compact('music'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreMusicRequest $request, Music $music)
    {
        $music->update($request->all());
        return redirect()->route('musics.index')->with('success', "Música atulizada com sucesso.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Music $music)
    {
        $music->delete();
        return redirect()->route('musics.index')->with('success', "Música deletada com sucesso.");
    }
}
