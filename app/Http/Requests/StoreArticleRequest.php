<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;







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

        // creo una richiesta per il form che posso inserire dati; 
[
        'name'        => 'required|min:3',
        'description' => 'required|required',
        'price'      => 'required|numeric',
        'image'    => 'nullable|image|max:2048',
    ];



            //
        
    }


    public function messages(){
return [
'name.required' => 'Il nome è richiesto!',
'name.min' => 'Il nome deve avere almeno 3 caratteri!',
'description.required' => 'Campo richiesto obbligatorio!',
'price.required'=> 'Il prezzo è obbligatorio inserirlo!',
'price.numeric' => 'Il prezzo deve contenere obbligaroriamente un numero!',
'image.img'=> 'Il file,immagine,  è obbligatorio!',
'image.max'=> 'L\'immagine non può superare i 2MB.',
// stringhe possibili ai campi con messaggio
];

    }




    public function after():array{


    return [


    function (Validator $validator){
        //esempio di validazione possibile

        if($this->price < 0){

        $validator->errors()->add('price', 'Il prezzo non può essere negativo!');
        }
    }
    ];
}
}