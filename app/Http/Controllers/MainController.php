<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MainController extends Controller
{
    public function novaPagina(): View {
        return view('nova_pagina');
    }

    public function testes(Request $request) {
        
        //Dados do usuário autenticado:
        $id = auth()->user()->id;
        //ou
        $id = $request->user()->id;
        $username = auth()->user()->email;
        //ou
        $username = $request->user()->email;

        echo $username;
    }

    public function novaPaginaPublica(): View {
        return view('nova_pagina_publica');
    }

    public function mainLogout() {
        //Fazer o logout sem POST:
        Auth::logout();
        //Invalidar a sessão e regenerar o token:
        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }
}
