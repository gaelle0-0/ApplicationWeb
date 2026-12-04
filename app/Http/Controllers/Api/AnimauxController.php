<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerAnimalApiRequest;
use App\Http\Resources\AnimalResource;
use App\Models\Animaux;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Illuminate\Support\Facades\Gate;

class AnimauxController extends Controller
{
    public function index()
    {
        $animaux = Animaux::query()
            ->with('user:id,name')
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(10);

        return AnimalResource::collection($animaux);
    }

    public function show(Animaux $animal): AnimalResource
    {
        abort_if(! $animal->published_at, 404);

        return new AnimalResource($animal->load('user:id,name'));
    }

    public function store(EnregistrerAnimalApiRequest $request)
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

        return (new AnimalResource($animal->load('user:id,name')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(EnregistrerAnimalApiRequest $request, Animaux $animal): AnimalResource
    {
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

        return new AnimalResource($animal->load('user:id,name'));
    }

    public function destroy(Animaux $animal)
    {
        Gate::authorize('delete', $animal);

        $path = $animal->image_path;
        $animal->delete();

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        return response()->noContent();
    }
}