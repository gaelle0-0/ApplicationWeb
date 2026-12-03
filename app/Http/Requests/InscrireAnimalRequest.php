<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InscrireAnimalRequest extends FormRequest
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
            'animal_id' => [
                'required',
                'integer',
                // L'animal doit appartenir au compte connecté
                Rule::exists('animaux', 'id')->where('user_id', $this->user()->id),
                // Pas déjà inscrit à cette activité
                Rule::unique('animal_rencontre', 'animal_id')
                    ->where('rencontre_id', $this->route('rencontre')->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'animal_id.required' => 'Veuillez choisir un animal.',
            'animal_id.exists'   => "Vous ne pouvez inscrire que vos propres animaux.",
            'animal_id.unique'   => 'Cet animal est déjà inscrit à cette activité.',
        ];
    }
}
