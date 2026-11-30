<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class TesteController extends Controller
{
    public function mostrarteste(Request $request): View
    {
        return view('teste', [
            'usuario' => $request->attributes->get('usuario'),
        ]);
    }
}
