<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Http\Requests\StoreArticleRequest;




class PublicController extends Controller



{
    
    // Mostra la homepage- LISTA
    public function index()
    {
        return view('homepage');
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
    public function store(StoreArticleRequest $request)
    {
        $path = null;

        if ($request->hasFile('immagine')) {
            $path = $request->file('immagine')->store('images', 'public');
        }

        Article::create([
            'nome'        => $request->nome,
            'descrizione' => $request->descrizione,
            'prezzo'      => $request->prezzo,
            'immagine'    => $path,
        ]);

        return redirect()->route('articoli')->with('success', 'Articolo Inserito! ');
    }




}
