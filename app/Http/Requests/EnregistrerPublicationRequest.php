<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnregistrerPublicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'animal_id'   => ['required', 'integer',
                Rule::exists('animaux', 'id')->where('user_id', $this->user()->id)],
            'image'       => ['required', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
            'description' => ['nullable', 'string', 'max:2200'],
        ];
    }

    public function messages(): array
    {
        return [
            'animal_id.required' => "Veuillez choisir le profil d'un animal.",
            'animal_id.exists'   => 'Vous pouvez publier seulement sur vos propres animaux.',
            'image.required'     => 'Veuillez sélectionner une photo.',
            'image.mimes'        => 'Le fichier doit être une image en JPG, PNG, WebP ou AVIF.',
            'image.max'          => "L'image ne doit pas dépasser 4 Mo.",
        ];
    }
}