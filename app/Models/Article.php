<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
class Article extends Model
{
//attributi da salvataggio dati DB; 
    protected $fillable =
    [

'name',
'description',
'price',
'image'




    ];

}


