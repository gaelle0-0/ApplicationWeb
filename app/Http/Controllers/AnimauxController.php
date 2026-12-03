<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Throwable;
use App\Http\Requests\EnregistrerAnimalRequest;
use App\Models\Animaux;
use App\Models\User;
use App\Models\Groupe;
use App\Models\Commentaire;
use App\Models\Publication;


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
        return view("animaux.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EnregistrerAnimalRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $path = $request->file('image')?->store('animaux', 'public');

        try {
            $animal = Animaux::create([
                ...$data,
                'image_path' => $path,
                'user_id' => $request->user()->id,
                'published_at' => now(),
            ]);
        } catch (Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            throw $exception;
        }
        return redirect()->route('account.show')
            ->with('status', 'Animal créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Animaux $animal): View
    {
        abort_if($animal->published_at === null, 404);

        return view('animaux.show', [
            'animal' => $animal->load('user', 'comments', 'groupe', 'publications'),
            'groupes' => Groupe::orderBy('nom')->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Animaux $animal): View
    {
        Gate::authorize('update', $animal);
        return view('animaux.edit', compact('animal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EnregistrerAnimalRequest $request, Animaux $animal): RedirectResponse
    {
        Gate::authorize('update', $animal);

        $data = $request->safe()->except('image');
        $newPath = $request->file('image')?->store('animaux', 'public');
        $oldPath = $animal->image_path;

        try {
            $animal->update([
                ...$data,
                ...($newPath ? ['image_path' => $newPath] : []),
            ]);
        } catch (Throwable $exception) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }
            throw $exception;
        }

        if ($newPath && $oldPath) {
            Storage::disk('public')->delete($oldPath);
        }

        return redirect()->route('animaux.show', $animal)
            ->with('status', 'Animal modifié.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Animaux $animal): RedirectResponse
    {
        Gate::authorize('update', $animal);

        $path = $animal->image_path;

        if ($path) {
            Storage::disk('public')->delete($path);
        }
        $animal->delete();
        return redirect()->route('animaux.index')
            ->with('status', 'Animal supprimé.');
    }

    public function destroyImage(Animaux $animal): RedirectResponse
    {
        Gate::authorize('update', $animal);
        $path = $animal->image_path;

        

        if ($path) {
             Storage::disk('public')->delete($path);
        }
        $animal->update(['image_path' => null]);
        return redirect()->route('animaux.edit', $animal)
            ->with('status', __('interface.image_deleted'));
    }
}
