<?php

namespace App\Http\Controllers;

use App\Http\Controllers\RencontreController;
use App\Http\Requests\EnregistrerRencontreRequest;
use App\Models\Rencontre;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;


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
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->paginate(10);

        return view('activites.index', compact('rencontres'));
    }

    public function show(Rencontre $rencontre): View
    {
        return view('activites.show', [
            'rencontre' => $rencontre->load('user:id,name'),
        ]);
    }
}