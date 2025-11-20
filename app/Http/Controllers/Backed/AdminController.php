<?php

namespace App\Http\Controllers\Backed;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Validator;

class AdminController extends Controller
{
    public function Login()
    {
        $rootExists = User::where('id_tipo', 1)->exists();
        return view('admin/login.login', compact('rootExists'));

    }

    public function loginInicio(Request $request)
    {
        //con esto ya podemos recibir los parametros que esta enviando nuestro....
        $credenciales = $request->validate([
            'email' => 'required',
            'password' => 'required'
            //aca ponemos el required en la contraseña no tengo un liminte.

        ]);

        $credenciales['email'] = strtolower($credenciales['email']);
        //esto hace que si el correo esta en mayuscula lo pone en miniscula.

        /*esto verifica si las variables o las credenciales que se estan ingresando en el formulario realmente existe va generar
        una seccion 'si existe okey pasa ve a la vista de home o la vista que te corresponda'*/
        if (Auth::attempt($credenciales)) {
            $request->session()->regenerate();
            $usuario = Auth::user(); //creamos un usuario y la guarda en la variable user

            return redirect()->route('home')->with('succes', 'has iniciado seccion ');  //redirige a la vista home.

        } else {
            return redirect()->route('login')->with('error', 'credenciales incorrectas'); //si las contraseña son incorrecta que me envie al formulario
        }
    }

    public function home()
    {
        if (Auth::check()) {
            $usuario = Auth::user();
            $nombre = $usuario->name;
            $tipo = $usuario->tipo->nombre;

        }
        return view('admin/home.home', compact('usuario', 'nombre', 'tipo'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login'); //retorname  al admistrador controle , osea me expulsa al lobby
    }

    public function registro()
    {

        return view('admin/login.registro');

    }

    public function registrousuario(Request $request)
    {

        $validator = Validator::make($request->query->all(), [
            'name' => 'required' | 'string' | 'max:255',
            'email' => 'required' | 'string' | 'email' | 'max:255' | 'unique:users',
            'password' => 'required' | 'string' | 'min:8',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = strtolower($request->email); //esto es para que las letras mayuscula lo pone minusculasw
        $user->password = Hash::make($request->password);
        $user->id_tipo = 2; //el 2 es para que sea usuario normal, el 1 es para administrador.


        $user->save();

        return redirect()->route('login')->with('success', 'Registro exitoso!');



    }

}




