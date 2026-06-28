<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Http\Requests\StoreArticleRequest;




class PublicController extends Controller

{
 
    // Mostra tutti gli articles
    public function articles()
    {
        $articles = Article::all();
        return view('articles', compact('articles'));
    }


    // CREAZIONE FORM
    public function create()
    {
        return view('create');
    }


    // METODO store; immetterà e salverà gli articoli; inducendoli ad un'unica vista index
    // Salva il nuovo Article nel DB
    public function store(StoreArticleRequest $request)
    {
        $path = null;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
        }

        Article::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'      => $request->price,
            'image'    => $path,
        ]);

        return redirect()->route('articles')->with('success', 'Articolo Inserito! ');
    }




}
