<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Animaux;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;


class EnregistrerAnimalApiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if ($this->isMethod('post')) {
            return Gate::allows('create', Animaux::class);
        }

        return Gate::allows('update', $this->route('animal'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $presence = $this->isMethod('post') ? 'required' : 'sometimes';

        return [
            'nom' => [
                $presence, 'string', 'max:60',
                Rule::unique('animaux', 'nom')
                    ->where(fn ($q) => $q->where('user_id', $this->user()->id))
                    ->ignore($this->route('animal')),
            ],
            'espece' => [$presence, 'string', 'max:60'],
            'image' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
