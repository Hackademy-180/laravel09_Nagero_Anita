<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;





class PublicController extends Controller



{
    
    // Mostra la homepage- LISTA
    public function index()
    {
        return view('home');
    }

    // Mostra tutti gli articoli
    public function articoli()
    {
        $articoli = Article::all();
        return view('articoli', compact('articoli'));
    }


    // CREAZIONE FORM
    public function crea()
    {
        return view('crea');
    }

    // Salva il nuovo Article nel DB
    public function store(Request $request)
    {
        Article::create([

            'nome'        => $request->nome,
            'descrizione' => $request->descrizione,
            'prezzo'      => $request->prezzo,
            'immagine'    => $request->immagine ?? null,

        ]);

        return redirect()->route('articoli');
    }
}
