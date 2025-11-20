<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\Response;

class AutenticarUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    /*la funcion handle solo hace que el objecto de la solicitud entrante que es el request  y el clouser next  es la funcion que pasa la solicitud
    a la siguiente o controlador*/
    public function handle(Request $request, Closure $next, int $necesitologin=0): Response //response  retorna una respuesta true o false
    {
        if ($necesitologin){
             if (Auth::check()){  // verificamos si el usuario esta autenticado si tiene los datos  exsistente pasas
                 return $next($request);
             }

            return Redirect::route('login')->withErrors(['error'=>'Session Expirada. Por favor inicia seccion de Nuevo']);
          }
          /*si necesita auntenticacion el usuario esta auntenticado permite el acceso  si se necesita auntenticacion y el usuario no esta auntenticado
          redirige a la vista de login*/
             if (!Auth::check()) { //si el usuario no necesita login verifica si es usuario no esta autenticado ese usuario y si no no
             return $next($request);
          }

          return Redirect::route('home'); //si el usuario esta identificado no necesta login redirigue a home


        }

    }

