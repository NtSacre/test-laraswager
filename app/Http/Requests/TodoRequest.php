<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class TodoRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'completed' => 'boolean',
            'user_id' => 'required|exists:users,id',
             'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'file' => 'nullable|file|max:5120'
        ];
    }

     public function messages()
{
    return [
        'title.required' => 'Le titre est obligatoire.',
        'title.string' => 'Le titre doit être une chaîne de caractères.',
        'title.max' => 'Le titre ne doit pas dépasser 255 caractères.',
        'description.string' => 'La description doit être une chaîne de caractères.',
        'completed.boolean' => 'Le champ completed doit être un booléen.',
        'user_id.required' => 'L’identifiant de l’utilisateur est obligatoire.',
        'user_id.exists' => 'L’utilisateur spécifié n’existe pas.',
        'image.image' => 'Le fichier doit être une image.',
        'image.mimes' => 'L’image doit être au format jpg, jpeg ou png.',
        'image.max' => 'L’image ne doit pas dépasser 2 Mo.',
        'file.file' => 'Le champ file doit être un fichier.',
        'file.max' => 'Le fichier ne doit pas dépasser 5 Mo.',
            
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