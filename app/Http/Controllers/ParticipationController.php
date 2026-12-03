<?php

namespace App\Http\Controllers;

use App\Http\Requests\InscrireAnimalRequest;
use App\Models\Animaux;
use App\Models\Rencontre;
use App\Notifications\InscriptionConfirmee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ParticipationController extends Controller
{
    public function store(InscrireAnimalRequest $request, Rencontre $rencontre): RedirectResponse
    {
        $animal = Animaux::findOrFail($request->validated('animal_id'));

        $inscrit = DB::transaction(function () use ($rencontre, $animal) {
            // Verrouille la ligne : deux inscriptions en même temps
            // ne peuvent pas prendre la dernière place.
            $verrou = Rencontre::whereKey($rencontre->id)->lockForUpdate()->firstOrFail();

            if ($verrou->animaux()->count() >= $verrou->places) {
                return false;
            }

            $verrou->animaux()->attach($animal->id);

            return true;
        });

        if (! $inscrit) {
            return back()->withErrors(['animal_id' => "L'activité est pleine."]);
        }

        $request->user()->notify(new InscriptionConfirmee($animal, $rencontre));

        return redirect()->route('activites.show', $rencontre)
            ->with('status', "{$animal->nom} est inscrit à l'activité.");
    }
    
    public function destroy(Rencontre $rencontre, Animaux $animal): RedirectResponse
    {
        // Seul le propriétaire de l'animal peut le désinscrire
        Gate::authorize('update', $animal);

        $rencontre->animaux()->detach($animal->id);

        return back()->with('status', "{$animal->nom} a été désinscrit de « {$rencontre->titre} ».");
    }
}
