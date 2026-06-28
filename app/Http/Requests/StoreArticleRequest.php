<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.- campo booleano, serve per autorizzzarlo;
     */
    public function authorize(): bool
    {
        // Qui cambio il Valore; return false;
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return 

// creo una richiesta per il form che posso inserire dati; campo immagine compreso;
[
        'nome'        => 'required|min:3',
        'descrizione' => 'required|required',
        'prezzo'      => 'required|numeric',
        'immagine'    => 'nullable|image|max:2048',
    ];



            //
        
    }


    public function messages(){
return [

// stringhe possibili ai campi con messaggio
];

    }
}
