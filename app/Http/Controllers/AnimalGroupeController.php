<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AjouterGroupeRequest;
use App\Models\Animaux;
use Illuminate\Http\RedirectResponse;

class AnimalGroupeController extends Controller
{
    public function update(AjouterGroupeRequest $request, Animaux $animal): RedirectResponse
    {
        $animal->groupe_id = $request->validated('groupe_id');
        $animal->save();

        return redirect()->route('animaux.show', $animal)
            ->with('success', "L'animal a été ajouté au groupe.");
    }
}
