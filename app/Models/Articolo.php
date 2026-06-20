<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articolo extends Model
{

    // Per i test migrazioni ed i factory(traits utili nei modelli)
    // use HasFactory;
    //// $fillable indica i campi salvabili con Post::create([...])


    //ATTRIBUTI Assegnabili
    //
    protected $fillable = ['nome', 'descrizione', 'prezzo', 'immagine'
];

    //Relazioni se necessarie;..
}



//relazione con migrazioni poichè riempie di dati, le tabelle migrazioni di db
// Relazioni, Richiesta, chiave esterna ritorna modello singolo,
// Altro punto focale di laravel struttura; ORM; mappatore di oggetti, tarmite i modelli e relazioni- le richieste (query)
// MYSQL-> RDBMS -> RELATIONAL DATABASE MANAGEMENTS SYSTEM; GESTORI DI DATABASE; software ci fan creare e modificare i database,
