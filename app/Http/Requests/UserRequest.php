<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
          'age' => 'required|integer|min:0',
            'email' => 'required|email|unique:users,email',
            'active' => 'boolean'
        ];
    }

    public function messages()
{
    return [
       'nom.required' => 'Le nom  est obligatoire.',
        'nom.unique' => 'Ce nom d’utilisateur existe déjà.',
       'nom.string' => 'Le nom doit être une chaîne de caractères.',
       'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
         'prenom.required' => 'Le prénom est obligatoire.',
        'prenom.string' => 'Le prénom doit être une chaîne de caractères.',
        'prenom.max' => 'Le prénom ne doit pas dépasser 255 caractères.',
        'age.required' => 'L’âge est obligatoire.',
        'age.integer' => 'L’âge doit être un entier.',
        'age.min' => 'L’âge doit être au moins 0.',
        'email.required' => 'L’adresse e-mail est obligatoire.',
        'email.email' => 'L’adresse e-mail doit être valide.',
        'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
        'active.boolean' => 'Le champ active doit être un booléen.',
            
    ];
}

    protected function failedValidation(Validator $validator)
    {
        $errors = $validator->errors();

        throw new HttpResponseException(response()->json([
            'errors' => $errors,
        ], 422));
    }
}