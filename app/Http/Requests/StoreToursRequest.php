<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreToursRequest extends FormRequest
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
            'periode' => 'integer|min:1',
            'date_prevue' => 'required|date',
            'montant_recu' => 'numeric|min:0',
            'id_utilisateur' => 'required|exists:utilisateurs,id',
            'date_reception' => 'nullable|date',
            'statut'=>'in:planifie,execute',
        ];
    }
}
