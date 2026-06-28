<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
      // Mostra la homepage- LISTA
    public function index()
    {
        return view('homepage');
    }

}
