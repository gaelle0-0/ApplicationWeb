<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnregistrerPublicationRequest;
use App\Models\Animaux;
use App\Models\Publication;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Throwable;

class PublicationController extends Controller
{
    public function index(Request $request): View
    {
        $recherche = trim((string) $request->query('q', ''));

        $publications = Publication::query()
            ->with('animal:id,nom,espece')
            ->withCount(['likeurs', 'commentaires'])
            ->when($recherche !== '', function ($query) use ($recherche) {
                $query->where(function ($q) use ($recherche) {
                    $q->where('description', 'like', "%{$recherche}%")
                      ->orWhereHas('animal', fn ($a) => $a
                          ->where('nom', 'like', "%{$recherche}%")
                          ->orWhere('espece', 'like', "%{$recherche}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('publications.index', compact('publications', 'recherche'));
    }

    public function create(Request $request): View
    {
        $mesAnimaux = Animaux::where('user_id', $request->user()->id)->orderBy('nom')->get();

        return view('publications.create', [
            'mesAnimaux' => $mesAnimaux,
            'animalChoisi' => $request->query('animal'),
        ]);
    }

    public function store(EnregistrerPublicationRequest $request): RedirectResponse
    {
        $path = $request->file('image')->store('publications', 'public');

        try {
            $publication = new Publication(['description' => $request->validated('description')]);
            $publication->animal_id = $request->validated('animal_id');
            $publication->user_id = $request->user()->id;
            $publication->image_path = $path;
            $publication->save();
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($path);
            throw $exception;
        }

        return redirect()->route('publications.show', $publication)
            ->with('status', 'Publication ajoutée.');
    }

    public function show(Request $request, Publication $publication): View
    {
        $publication->load('animal:id,nom', 'user:id,name', 'commentaires.user:id,name')
            ->loadCount('likeurs');

        $dejaAime = $request->user()
            ? $publication->likeurs()->whereKey($request->user()->id)->exists()
            : false;

        return view('publications.show', compact('publication', 'dejaAime'));
    }

    public function aimer(Request $request, Publication $publication): RedirectResponse
    {
        $publication->likeurs()->toggle($request->user()->id);

        return back();
    }

    public function commenter(Request $request, Publication $publication): RedirectResponse
    {
        $data = $request->validate(
            ['contenu' => ['required', 'string', 'max:500']],
            ['contenu.required' => 'Le commentaire ne peut pas être vide.']
        );

        $commentaire = $publication->commentaires()->make($data);
        $commentaire->user_id = $request->user()->id;
        $commentaire->save();

        return redirect()->route('publications.show', $publication)
            ->with('status', 'Commentaire ajouté.');
    }

    public function destroy(Publication $publication): RedirectResponse
    {
        Gate::authorize('delete', $publication);

        $path = $publication->image_path;
        $animal = $publication->animal_id;

        $publication->delete();
        Storage::disk('public')->delete($path);

        return redirect()->route('animaux.show', $animal)
            ->with('status', 'Publication supprimée.');
    }
}