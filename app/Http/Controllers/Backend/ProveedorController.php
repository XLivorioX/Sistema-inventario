<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProveedorController extends Controller
{

    public function vistaproveedor(){
        if (Auth()->check()){
            $usuario = Auth::user();
            $nombre = $usuario->name;
            $tipo = $usuario->tipo->nombre;
    }
        return view('admin.proveedor.index', compact('nombre','tipo'));
    }
}
