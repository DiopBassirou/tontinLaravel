<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUtilisateursRequest extends FormRequest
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
            'email' => 'email|unique:utilisateurs,email',
            'telephone' => 'required|string|unique:utilisateurs,telephone',
            'password' => 'required|string|min:4',
            'role' => 'in:admin,user',
            'is_active' => 'boolean',
        ];
    }
    public function messages(): array
    {
        return [
            'telephone.unique' => 'USER_ALREADY_EXISTS:Utilisateur déjà existant avec ce numéro',
            'email.unique' => 'EMAIL_ALREADY_EXISTS:Cet email est déjà utilisé',
        ];
    }

}
