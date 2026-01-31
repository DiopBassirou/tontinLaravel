<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMembresRequest extends FormRequest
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

            'nom' => 'required|string|max:255',
            'telephone' => 'required|string',
            'email' => 'nullable|email',

            'role' => 'required|in:membre,trésorier,gestionnaire',
            'position' => 'integer|min:1',
            'date_adhesion' => 'required|date',
        ];
    }
}
