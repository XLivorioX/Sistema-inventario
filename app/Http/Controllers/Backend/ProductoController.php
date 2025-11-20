<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Laboratorio;
use App\Models\Presentacion;
use App\Models\Producto;
use App\Models\Tipo;
use App\Models\TipoProducto;
use File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function vistaproductos()
    {

        if (Auth::check()) {
            $usuario = Auth::user();
            $nombre = $usuario->name;
            $tipo = $usuario->tipo->nombre;

        }
        $pre = Presentacion::where('estado', 'Activo')->get(); //con eto llamamos todos los datos y ponemos que solo los datos activos nos muestre.
        $lab = Laboratorio::where('estado', 'Activo')->get(); //con eto llamos todos los datos
        $tip = TipoProducto::where('estado', 'Activo')->get();


        return view('admin.productos.index', compact('usuario', 'nombre', 'tipo', 'pre', 'lab', 'tip')); //aca buscamos donde esta ubicado el archivo producto.


    }

    public function crear_producto(Request $request)
    {
        /* dd($request->all()); */ //con esto podemos ver que tipo de respuesta nos muestra al enviar datos.
        $validateData = $request->validate([
            'nombre_producto' => 'required|max:100',
            'concentracion' => 'required',
            'adicional' => 'nullable',
            'precio' => 'required',
            'Presentacion' => 'required',
            'laboratorio' => 'required',
            'tipo' => 'required',
        ]);

        $productoexiste = Producto::where('nombre', $validateData['nombre_producto'])
            ->where('id_present', $validateData['Presentacion'])
            ->where('id_lab', $validateData['laboratorio'])
            ->where('id_tip_prod', $validateData['tipo'])
            ->first();

        if ($productoexiste) {
            return response()->json([
                'status' => 'error',
                'error_message' => 'El producto ya existe con esos Atributos.'
            ]);
        }

        //Aca hacemos que nos mande los datos
        $producto = new Producto();
        $producto->nombre = $validateData['nombre_producto'];
        $producto->concentracion = $validateData['concentracion'];
        $producto->adicional = $validateData['adicional'];
        $producto->precio = $validateData['precio'];
        $producto->id_lab = $validateData['laboratorio'];
        $producto->id_tip_prod = $validateData['tipo'];
        $producto->id_present = $validateData['Presentacion'];



        $producto->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Producto creado correctamente.'
        ]);


    }

    public function buscar_productos(Request $request)
    {
        $consulta = $request->input('consulta');
        $query = Producto::with(['laboratorio', 'tipoProducto','presentacion']) //mediante esto estariamos accediendo a las 3 tablas es como un array
        ->where('estado','Activo');

        if(!empty($consulta)) {
            $query->where('nombre', 'LIKE', '%'. $consulta. '%');

        }else{
            $query->orderBy('nombre');
        }

        $productos = $query->limit(25)->get();

        $productosRespuesta = $productos->map(function ($producto) {
            return [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'concentracion' => $producto->concentracion,
                'adicional' => $producto->adicional,
                'precio' => $producto->precio,
                'stock' => $producto->stock,
                'laboratorio' => optional($producto->laboratorio)->nombre ?? 'Sin laboratorio',
                'id_laboratorio' => $producto->id_lab,
                'tipo_producto'=>$producto->tipoProducto->nombre,
               /*  'id_tipo_producto' => $producto->id_tipo_prod, */
                'id_presentacion' => $producto->id_present,
                'presentacion' => optional($producto->presentacion)->nombre ?? 'Sin presentación',
                'avatar' => $producto->avatar && file_exists(public_path('storage/producto/'.$producto->avatar))
                    ? asset('storage/producto/'.$producto->avatar)
                    : asset('img/lin2.jpg'),
            ];
        });




        return response()->json($productosRespuesta); //pasamos una respueta al producto

    }

    public function cambiar_avatar(Request $request){


        $validateData = $request->validate([
            'photo' =>'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        //con esto podemos ver que foto nos muestra
        /* dd($request->file('photo')); */

        $producto = Producto::find($request->input('producto_id'));
         if ($producto){
            //guarda la nueva imagen
            if($request->hasFile('photo')){
                $file = $request->file('photo');
                $filename = time().'.'.$file->getClientOriginalExtension();
                $filePath ='producto/' . $filename; //ruta donde se almacenara la imagen

                //verificar que el directorio exista y crearlo si no existe
                $directory = storage_path('app/public/producto');
               if(!File::exists($directory)) {
                   File::makeDirectory($directory, 0755, true); //crear el directorio si no existe
                }
                //elimina la imagen antigua si existe
                if ($producto->avatar){
                    Storage::delete('public/producto/'.$producto->avatar);

                }
                //guardar la nueva imagen en el directorio 'producto' dentro de'storage/app/public
                $file->storeAs('public/producto', $filename);

                //actualizar el campo 'avatar en la base de dato
                $producto->avatar = $filename;
                $producto->save();

                // retornar una respuesta a Json con la nueva ruta de imagen
                return response()->json([
                    'alert' => 'edit',
                    'ruta' => asset('storage/producto/'.$producto->avatar)
                ]);
            }
        }

        //retornar un error si el producto no se encuentra
        return response()->json([
            'alert' => 'error'
        ], 400);


    }

    public function editar_productos(Request $request){  //cuando es post se pone Request

        $producto = Producto::find($request->id_edit_prod);

        if(!$producto){
            return response()->json([
                'status' => 'error',
                'message' => 'Producto no encontrado'
            ], 400);
        }
        $producto->update([
            'nombre' => $request->edit_nombre,
            'concentracion' => $request->edit_concentracion,
            'adicional' => $request->edit_adicional,
            'precio' => $request->edit_precio,
            'id_lab' => $request->edit_laboratorio,
            'id_tipo_prod' => $request->edit_tipo,
            'edit_presentacion' => $request->edit_id_presentacion,
        ]);
        return response()->json([
            'status' => 'success',
            'message' => 'Producto actualizado correctamente'
        ]);
    }

    public function eliminar_producto($id){  //esta funciona espera un parametro, en que en la ruta hay un url id
        //primero vamos a verificar si  el producto tiene lote  activo, si tiene un lote activo va retornar un true osea un si, verdadero

        $lotesActivos = DB::table('lote') //aca miramos en la bd
            ->where('id_prod', $id)
            ->where('estado', 'Activo')
            ->exists(); //retornar un true si hay un lote activo

            //aca hacemos una validacion si hay lotes activos no se va poder eliminar o borrar.
        if($lotesActivos){
            return response()->json('no borrado');
        }


        //Actualizar el estado del producto a 'Inactivo'
        $actualizado = DB::table('productos')
            ->where('id', $id)
            ->update(['estado' => 'Inactivo']);
        if ($actualizado) {
            return response()->json('borrado');
        }
            return response()->json('no borrado');

}


}
