<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Articolo;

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
        $articoli = Articolo::all();
        return view('articoli', compact('articoli'));
    }


    // CREAZIONE FORM
    public function crea()
    {
        return view('crea');
    }

    // Salva il nuovo articolo nel DB
    public function store(Request $request)
    {
        Articolo::create([

            'nome'        => $request->nome,
            'descrizione' => $request->descrizione,
            'prezzo'      => $request->prezzo,
            'immagine'    => $request->immagine,

        ]);

        return redirect()->route('articoli');
    }
}
