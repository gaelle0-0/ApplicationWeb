<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EnregistrerRencontreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titre'       => ['required', 'string', 'max:100'],
            'date'        => ['required', 'date', 'after_or_equal:today'],
            'lieu'        => ['required', 'string', 'max:255'],
            'places'      => ['required', 'integer', 'min:1', 'max:500'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
    public function messages(): array
    {
        return [
            'titre.required'        => "Le titre de l'activité est obligatoire.",
            'date.required'         => 'La date est obligatoire.',
            'date.after_or_equal'   => 'La date ne peut pas être dans le passé.',
            'lieu.required'         => "L'endroit est obligatoire.",
            'places.required'       => 'Le nombre de places est obligatoire.',
            'places.min'            => 'Il faut au moins 1 place.',
        ];
    }
}
