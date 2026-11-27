<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\usuarios;
use App\Models\rol;

class usuariosViewController extends Controller
{
    public function index()
    {
        $rol = rol::whereRaw('LOWER(nombre) != ?', ['administrador'])->orderByDesc('id')->get();
        $usuarios = usuarios::with('rol')->orderByDesc('id')->get();
        return view('usuarios', compact('usuarios', 'rol'));
    }

}
