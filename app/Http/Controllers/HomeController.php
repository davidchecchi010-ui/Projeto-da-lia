<?php

namespace App\Http\Controllers;

use App\Models\Admins;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->attributes->get('usuario');

        return view('home_controller', [
            'usuario' => $usuario,
            'ehAdmin' => $usuario !== null
                && Admins::where('usuario_id', $usuario->id)->exists(),
        ]);
    }
}
