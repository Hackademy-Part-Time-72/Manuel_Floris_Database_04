<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookStoreRequest extends FormRequest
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
            'name' => ['required', 'min:3', 'max:100'],
            'pages' => ['required'],
            'year' => ['required', 'digits:4'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nome libro obbligatorio.',
            'name.min' => 'Libro minimo 3 caratteri.',
            'pages.required' => "Numero di pagine obbligatorie.",
            'year.required' => "L'anno è obbligatorio.",
            'year.digits' => "L'anno deve essere composto esattamente da 4 numeri.",
            'image.mimes' => "L'immagine deve essere un file immagine.",
            'image.max' => "L'immagine deve avere un peso massimo di 2MB.",

        ];
    }
}
