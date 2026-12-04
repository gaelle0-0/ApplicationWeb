<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AjouterGroupeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Seul le propriétaire de l'animal (AnimauxPolicy::update)
        return $this->user()->can('update', $this->route('animal'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'groupe_id' => ['required', 'integer', 'exists:groupes,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'groupe_id.required' => 'Veuillez sélectionner un groupe.',
            'groupe_id.exists'   => "Ce groupe n'existe pas.",
        ];
    }
}
