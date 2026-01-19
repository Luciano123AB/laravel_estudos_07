<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller
{
    public function novaPagina(): View {
        return view('nova_pagina');
    }
}
