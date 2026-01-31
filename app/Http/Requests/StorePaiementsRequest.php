<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaiementsRequest extends FormRequest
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
            'id_tontine' => 'required|exists:tontines,id',
            'id_utilisateur' => 'required|exists:utilisateurs,id',
            'montant' => 'required|numeric|min:0',
            'mode_paiement' => 'required|string',
            'date_versement' => 'required|date',
            'periode' => 'nullable|integer|min:1',
        ];
    }
}
