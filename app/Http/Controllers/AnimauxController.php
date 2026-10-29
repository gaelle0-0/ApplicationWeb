<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animaux;
use Illuminate\Contracts\View\View;

class AnimauxController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $animaux = Animaux::query()
            ->with('user:id,name')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(10);

        return view('animaux.index', compact('animaux'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Animaux $animaux): View
    {
        abort_if($animal->published_at === null, 404);

        return view('animaux.show', [
            'animal' => $animal->load('user', 'comments'),
        ]);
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
