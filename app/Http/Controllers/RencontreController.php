<?php

namespace App\Http\Controllers;

use App\Http\Controllers\RencontreController;
use App\Http\Requests\EnregistrerRencontreRequest;
use App\Models\Rencontre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Animaux;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;


class RencontreController extends Controller
{
    public function create(): View
    {
        return view('activites.create');
    }

    public function store(EnregistrerRencontreRequest $request): RedirectResponse
    {
        $rencontre = new Rencontre($request->validated());
        $rencontre->user_id = $request->user()->id;
        $rencontre->save();

        return redirect()->route('activites.show', $rencontre)
            ->with('status', 'Activité créée.');
    }
    public function index(): View
    {
        $rencontres = Rencontre::query()
            ->withCount('animaux')
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->paginate(10);

        return view('activites.index', compact('rencontres'));
    }

    public function show(Request $request, Rencontre $rencontre): View
    {
        $rencontre->load('user:id,name', 'animaux:id,nom')->loadCount('animaux');

        // Mes animaux qui ne sont pas encore inscrits à cette activité
        $mesAnimaux = Animaux::query()
            ->where('user_id', $request->user()->id)
            ->whereDoesntHave('rencontres', fn ($q) => $q->whereKey($rencontre->id))
            ->orderBy('nom')
            ->get();

        return view('activites.show', compact('rencontre', 'mesAnimaux'));
    }
    
    public function destroy(Rencontre $rencontre): RedirectResponse
    {
        Gate::authorize('delete', $rencontre);

        $rencontre->delete();

        return redirect()->route('activites.index')
            ->with('status', 'Activité supprimée.');
    }
}