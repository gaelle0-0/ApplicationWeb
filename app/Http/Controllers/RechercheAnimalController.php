<?php

namespace App\Http\Controllers;
use App\Models\Animaux;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RechercheAnimalController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:50'],
        ]);

        $animaux = Animaux::query()
            ->whereNotNull('published_at')
            ->where(function ($query) use ($data) {
                $query->where('nom', 'like', '%'.$data['q'].'%')
                    ->orWhere('espece', 'like', '%'.$data['q'].'%');
            })
            ->orderBy('nom')
            ->limit(8)
            ->get(['id', 'nom', 'espece']);

        return response()->json([
            'data' => $animaux->map(fn (Animaux $animal) => [
                'id' => $animal->id,
                'label' => $animal->nom.' ('.$animal->espece.')',
                'url' => route('animaux.show', $animal),
            ]),
        ]);
    }
}
