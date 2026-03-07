<?php

namespace App\Http\Requests\Eleve;

use App\Models\Eleve;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEleveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var Eleve $eleve */
        $eleve = $this->route('eleve');

        return [
            'matricule' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('eleves', 'matricule')->ignore($eleve)],
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'prenom' => ['sometimes', 'required', 'string', 'max:255'],
            'sexe' => ['sometimes', 'required', 'string', Rule::in(['M', 'F'])],
            'date_naissance' => ['sometimes', 'required', 'date', 'before_or_equal:today'],
            'statut' => ['sometimes', 'nullable', 'string', 'max:50'],
            'classe_id' => ['sometimes', 'nullable', 'integer', 'exists:classes,id'],
        ];
    }
}
