<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTontinesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'montant_cotisation' => 'required|numeric|min:0',
            'frequence' => 'required|in:hebdomadaire,journalier,mensuel',
            'date_demarrage' => 'required|date',
            'id_utilisateur' => 'required|exists:utilisateurs,id',
            'nombre_max_membres' => 'nullable|integer|min:1',
            'mode_rotation' => 'required|in:ordre,aleatoire',
            'date_fin' => 'nullable|date|after:date_demarrage',
        ];
    }
}
