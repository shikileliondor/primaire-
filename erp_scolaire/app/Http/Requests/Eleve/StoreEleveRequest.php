<?php

namespace App\Http\Requests\Eleve;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEleveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'matricule' => ['required', 'string', 'max:255', Rule::unique('eleves', 'matricule')],
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'sexe' => ['required', 'string', Rule::in(['M', 'F'])],
            'date_naissance' => ['required', 'date', 'before_or_equal:today'],
            'statut' => ['nullable', 'string', 'max:50'],
            'classe_id' => ['nullable', 'integer', 'exists:classes,id'],
        ];
    }
}
