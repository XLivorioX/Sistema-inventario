<?php

namespace App\Http\Controllers\Backed;

use App\Http\Controllers\Controller;
use App\Models\Laboratorio;
use App\Models\Presentacion;
use App\Models\TipoProducto;
use Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AtributoController extends Controller
{
    public function vistaAtributos()
    {
        if (Auth::check()) {
            $usuario = Auth::user();
            $nombre = $usuario->name;
            $tipo = $usuario->tipo->nombre;

        }
        return view('admin/atributo.index', compact('usuario', 'nombre', 'tipo'));
    }

    public function crearlaborat(Request $request)
    {
        $request->validate([
            'nombrelaboratorio' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $xistelaboratorio = Laboratorio::where('nombre', $request->nombrelaboratorio)->first();
        if ($xistelaboratorio) {
            return back()->with('error', 'El laboratorio ya existe:' . $xistelaboratorio->nombre);
        }

        $path = null;
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('laboratorio', 'public');
        }
        $laboratorio = new Laboratorio();
        $laboratorio->nombre = $request->nombrelaboratorio;
        $laboratorio->foto = $path ? $path : 'default.png';
        $laboratorio->save();
        return back()->with('success', 'El laboratorio se ha creado correctamente');







    }

    public function listarlaboratorios(): JsonResponse
    {
        $laboratorios = Laboratorio::where('estado', 'Activo')->get()->map(function ($laboratorio) {

            $laboratorio->foto_url = $laboratorio->foto ? asset('storage/' . $laboratorio->foto) : null;
            return $laboratorio;

        });

        return response()->json(['lab' => $laboratorios]);

    }

    public function datoslaboratorios($id)
    {
        $laboratorio = Laboratorio::find($id);
        if ($laboratorio) {
            $laboratorio->foto_url = $laboratorio->foto ? asset('storage/' . $laboratorio->foto) : asset('img/3342177.png');
            return response()->json(['success' => true, 'lab' => $laboratorio]);
        } else {
            return response()->json(['success' => false, 'message' => 'Laboratorio no encontrado'], 404);
        }


    }
    public function actualizarlaboratorio(Request $request, $id)
    {

        $laboratorio = Laboratorio::find($id);
        if ($laboratorio) {
            $laboratorio->nombre = $request->input('edit_nombre');

            if ($request->hasFile('edit_nombre')) {
                $path = $request->file('edit_nombre')->store('laboratorio', 'public');
                $laboratorio->foto = $path;
            }
            $laboratorio->save();
            return response()->json(['success' => true, 'message' => 'El laboratorio se ha editado correctamente']);
        } else {
            return response()->json(['success' => false, 'message' => 'Laboratorio no encontrado'], 404);
        }


    }

    public function eliminarlaboratorio($id)
    {

        $lab = Laboratorio::find($id);
        if ($lab) {
            $lab->estado = 'Inactivo';
            $lab->save();
            return response()->json(['success' => true, 'message' => 'El laboratorio se ha eliminado correctamente']);

        } else {
            return response()->json(['success' => false, 'message' => 'Laboratorio no encontrado'], 404);
        }



    }


    //tipo
    public function crearTipoProd(Request $request)
    {
        $request->validate([
            'nombreTipo' => 'required|string|max:255',
        ]);

        $existetipo = TipoProducto::where('nombre', $request->nombreTipo)->first();
        if ($existetipo) {
            return response()->json(['success' => false, 'message' => 'El tipo de producto ya existe:' .$existetipo->nombre]);
        }
        $tipo = new TipoProducto();
        $tipo->nombre = $request->nombreTipo; //este nombre es nuestra bd que esta.
        $tipo->save();

        return response()->json(['success' => true, 'message' => 'El tipo de producto se ha creado correctamente.', 'tipo' => $tipo]);


    }

    public function listartipo()
    {
        $tipos = TipoProducto::where('estado', 'Activo')->get();
        return response()->json(['tip' => $tipos]);
    }

    public function editarTipo($id)
    {
        $tipo = TipoProducto::find($id);
        if ($tipo) {
            return response()->json(['success' => true, 'tipo' => $tipo]);
        } else {
            return response()->json(['success' => false, 'message' => 'Tipo de producto no encontrado'], 404);
        }

    }

    public function actualizarTipo(Request $request, $id)
    {
        $tipo = TipoProducto::find($id);
        if ($tipo) {
            $tipo->nombre = $request->input('EditarnombreTipo');
            $tipo->save();
            return response()->json(['success' => true, 'message' => 'El tipo de producto se ha editado correctamente', 'tipo' => $tipo]);
        } else {
            return response()->json(['success' => false, 'message' => 'Tipo de producto no encontrado'], 404);
        }
    }

    public function eliminarTipo($id)
    {
        $tipo = TipoProducto::find($id);
        if ($tipo) {
            $tipo->estado = 'Inactivo';
            $tipo->save();
            return response()->json(['success' => true, 'message' => 'El tipo de producto se ha eliminado correctamente']);
        } else {
            return response()->json(['success' => false, 'message' => 'Tipo de producto no encontrado'], 404);
        }
    }


    //presentacion
    public function crearPresentacion(Request $request)
    {
        $request->validate([
            'nombrePresentacion' => 'required|max:100',
        ]);

        $existepresentacion = Presentacion::where('nombre', $request->nombrePresentacion)->first();
        if ($existepresentacion) {
            return response()->json(['success' => false, 'message' => 'La Presentación del producto ya existe:' . $existepresentacion->nombre]);
        }
        $presentacion = new Presentacion();
        $presentacion->nombre = $request->nombrePresentacion; //este nombre es nuestra bd que esta.
        $presentacion->save();

        return response()->json(['success' => true, 'message' => 'La Presentación del producto se ha creado correctamente.', 'presentacion' => $presentacion]);
    }


    public function listarPresentacion()
    {
        $presentacion = Presentacion::where('estado', 'Activo')->get();
        return response()->json(['pre' => $presentacion]);
    }

    public function editarPresentacion($id)
    {
        $pre = Presentacion::find($id);
        if ($pre) {
            return response()->json(['success' => true, 'pre' => $pre]);
        } else {
            return response()->json(['success' => false, 'message' => 'No se ha encontrado la Presentacion'], 404);
        }

    }

    public function actualizarPresentacion(Request $request, $id)
    {
        $pre = Presentacion::find($id);
        if ($pre) {
            $pre->nombre = $request->input('EditarnombrePre');
            $pre->save();
            return response()->json(['success' => true, 'message' => ' La presentacion del producto se ha actualizo correctamente', 'pre' => $pre]);
        } else {
            return response()->json(['success' => false, 'message' => 'Presentacion no encontrado'], 404);
        }
    }


    public function eliminarPresentacion($id)
    {
        $pre = Presentacion::find($id);
        if ($pre) {
            $pre->estado = 'Inactivo';
            $pre->save();
            return response()->json(['success' => true, 'message' => 'La Presentacion se ha eliminado correctamente']);
        } else {
            return response()->json(['success' => false, 'message' => 'Tipo de producto no encontrado'], 404);
        }
    }










}
