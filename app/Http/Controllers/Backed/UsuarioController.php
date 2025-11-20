<?php
 namespace App\Http\Controllers\Backed;

use App\Http\Controllers\Controller;
use App\Models\Tipo;
use Auth;
//use Illuminate\Foundation\Auth\User;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;


class UsuarioController extends Controller
{
    public function listausuario()
    {
        if (Auth::check()) {
            $usuario = Auth::user();
            $nombre = $usuario->name;
            $tipo = $usuario->tipo->nombre;



            $user = User::with('tipo')-> where('estado','Activo')->get();   //el with  va concatenar el tipo de usuario, que me lo extraiga todos los datos

             $tipousuario = Tipo::all();


         return view('admin/usuario.index', compact('usuario', 'nombre', 'tipo', 'tipousuario','user'));

    }
}

    public function saveuser(Request $request)
    {

        /*  $request->validate([
             'nombre' =>'required|string|max:255',
             'email' =>'required|string|unique:users',
             'id_tipo' =>'required|exists:tipo, id'
         ]); */

        $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|string|unique:users',
            'id_tipo' => 'required', // Temporariamente sin la regla exists
        ]);

        $user = new User(); /* aca declarmos la variable todo lo  esta a la derecha se guarda en la izquierda $user */
        $user->name = $request->input('nombre');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password')); /*el datos que yo voy a pasar a mi formulario lo va incriptar  luego lo va enviar de lo contrario no va a guardar*/
        $user->id_tipo = $request->input('id_tipo');
        $user->save(); /* aca guardamos los datos en la base de datos */

        return redirect()->route('listausuario')->with('success', 'Usuario creado correctamente');
    }



   /*  public function verusuario($id) {
        $usuario = User::with('tipo')->find($id);
        return response()->json($usuario);
    } */

    public function verusuario($id)
    {
        // Buscar el usuario por ID
        $usuario = User::with('tipo')->find($id);

        // Verificar si el usuario existe
        if (!$usuario) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        // Retornar los datos del usuario en formato JSON
        return response()->json($usuario);


    }

    public function editarus($id)
    {
        // Buscar el usuario por ID
        $user = User::with('tipo')->find($id);

        // Verificar si el usuario existe
        if (!$user) {
            return response()->json(['error' => 'Usuario no encontrado'], 404);
        }

        // Retornar los datos del usuario en formato JSON
        return response()->json($user);




    }


    public function editar_usuario(Request $request){
    $request->validate ([
        'iduser' =>'required',
        'username' =>'required',
        'useremail' =>'required',
        'id_tipo_edit' =>'required',


    ]);
         $user = User::find($request->input('iduser'));
         $user->name = $request->input('username');
         $user->email = $request->input('useremail');
         $user->id_tipo = $request->input('id_tipo_edit');
         $user->save();

         return response()->json(['success' => true,'mensaje' => 'Usuario modificado correctamente']);

    }



  /*   public function eliminar_usuario($id){
        $usuario = User::find($id);

        if ($usuario) {
            $usuario-> estado ='Inactivo';
            $usuario->save();
            return response()->json(['success' => true,'mensaje' =>'usuario Inactivo']);
        }

        return response()->json(['error' => true,'mensaje' =>'usuario no encontrado']);

    } */



public function eliminar($id)
{
    $usuario = User::find($id);

    if ($usuario) {
        $usuario->Estado = 'Inactivo';

        if ($usuario->save()) {
            return response()->json([
                'success' => true,
                'message' => 'Usuario marcado como inactivo correctamente.'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo actualizar el usuario.'
            ]);
        }
    }

    return response()->json([
        'success' => false,
        'message' => 'Usuario no encontrado.'
    ]);
}

public function Usuariosinactivo()
{
    if (Auth::check()) {
        $usuario = Auth::user();
        $nombre = $usuario->name;
        $tipo = $usuario->tipo->nombre;



        $user = User::with('tipo')-> where('estado','Inactivo')->get();   //el with  va concatenar el tipo de usuario, que me lo extraiga todos los datos

         $tipousuario = Tipo::all();


     return view('admin/usuario.inactivo', compact('usuario', 'nombre', 'tipo', 'tipousuario','user'));

}
}

public function activarusuarios($id){
    $user = User::find($id);

    if (!$user) {
        return response()->json(['success' => false,'mensaje' =>'Usuario NO Encontrado']);
    }

    $user->estado='Activo';
    $user->save();

    return response()->json(['success' => true,'mensaje' =>'usuario activado Correctamente']);

    }

}
