<?php

use App\Http\Controllers\Backed\AdminController;
use App\Http\Controllers\Backed\AtributoController;
use App\Http\Controllers\Backed\UsuarioController;
use App\Http\Controllers\Backend\ProductoController;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\ProveedorController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//esto va ser una funcion que va verificar si el usuario esta autenticado
 Route::get('/', function () {

    //verificar si el usuariono no esta autenticado
    if(!auth()->check() ){
        return Redirect::action([AdminController::class,'login']);

    }
       /*  return Redirect::action([AdminController::class, 'home'])->name('home'); */
       return redirect()->route('home');


 });




Route::prefix('usuario')->group(function () {
        Route::get('/listausuario',[UsuarioController::class, 'listausuario'])->name('listausuario');
        Route::get('/Usuariosinactivo',[UsuarioController::class, 'Usuariosinactivo'])->name('Usuariosinactivo');

        Route::post('/saveuser',[UsuarioController::class, 'saveuser'])->name('saveuser');
        Route::get('/verusuario/{id}',[UsuarioController::class, 'verusuario'])->name('verusuario');

        //capturar los datos para editar
        Route::get('/editarus/{id}',[UsuarioController::class, 'editarus'])->name('editarus');
        //editar usuario
        Route::post('/editar_usuario', [UsuarioController::class, 'editar_usuario'])->name('editar_usuario');

        //eliminar usuario
        Route::post('/eliminar/{id}',[UsuarioController::class, 'eliminar'])->name('eliminar');

        Route::post('/activarusuarios/{id}',[UsuarioController::class, 'activarusuarios'])->name('activarusuarios');


});




Route::prefix('atributo')->group(function () {
    Route::get('/vistaAtributos',[AtributoController::class, 'vistaAtributos'])->name('vistaAtributos');
    Route::post('/crearlaborat',[AtributoController::class, 'crearlaborat'])->name('crearlaborat');
    Route::get('/listarlaboratorios',[AtributoController::class, 'listarlaboratorios'])->name('listarlaboratorios');
    Route::get('/datoslaboratorios/{id}',[AtributoController::class, 'datoslaboratorios'])->name('datoslaboratorios');
    Route::post('/actualizarlaboratorio/{id}',[AtributoController::class, 'actualizarlaboratorio'])->name('actualizarlaboratorio');
    Route::post('/eliminarlaboratorio/{id}',[AtributoController::class, 'eliminarlaboratorio'])->name('eliminarlaboratorio');


    //tipo

    Route::post('/crearTipoProd',[AtributoController::class, 'crearTipoProd'])->name('crearTipoProd');
    Route::get('/listartipo',[AtributoController::class, 'listartipo'])->name('listartipo');
    Route::get('/editarTipo/{id}',[AtributoController::class, 'editarTipo'])->name('editarTipo');
    Route::post('/actualizarTipo/{id}',[AtributoController::class, 'actualizarTipo'])->name('actualizarTipo');
    Route::post('/eliminarTipo/{id}',[AtributoController::class, 'eliminarTipo'])->name('eliminarTipo');


    //presentacion
    Route::get('/listarPresentacion',[AtributoController::class, 'listarPresentacion'])->name('listarPresentacion');
    Route::get('/editarPresentacion/{id}',[AtributoController::class, 'editarPresentacion'])->name('editarPresentacion');
    Route::post('/actualizarPresentacion/{id}',[AtributoController::class, 'actualizarPresentacion'])->name('actualizarPresentacion');
    Route::post('/eliminarPresentacion/{id}',[AtributoController::class, 'eliminarPresentacion'])->name('eliminarPresentacion');
    Route::post('/crearPresentacion',[AtributoController::class, 'crearPresentacion'])->name('crearPresentacion');


});

// rutas de productos
Route::prefix('productos')->group(function () {
    Route::get('/vistaproductos',[ProductoController::class, 'vistaproductos'])->name('vistaproductos');
    Route::post('/crear_producto',[ProductoController::class, 'crear_producto'])->name('crear_producto');
    Route::get('/buscar_productos',[ProductoController::class, 'buscar_productos'])->name('buscar_productos');
    Route::post('/cambiar_avatar',[ProductoController::class, 'cambiar_avatar'])->name('cambiar_avatar');
    Route::post('/editar_productos',[ProductoController::class, 'editar_productos'])->name('editar_productos');
    Route::post('/eliminar_producto/{id}',[ProductoController::class, 'eliminar_producto'])->name('eliminar_producto');
    /* Route::get('/cambiologo',[ProductoController::class, 'cambiologo'])->name('cambiologo'); */


});

//rutas para proveedor  cuando se crea una ruta primero code de backend/proveedor
Route::prefix('proveedor')->group(function (){
    Route::get('/vistaproveedor',[ProveedorController::class, 'vistaproveedor'])->name('vistaproveedor');


});







 Route::prefix('admin')->group(function() {


    Route::middleware('admin-logueado:0')->group(function() {
        Route::get('/', [AdminController::class,'login'])->name ('login');//es nuestra vista de login la ruta
        Route::get('/registro', [AdminController::class,'registro'])->name ('registro');
        Route::post('/loginInicio',[AdminController::class,'loginInicio'])->name ('loginInicio');
        Route::post('/registrousuario',[AdminController::class,'registrousuario'])->name ('registrousuario'); //esto es una ruta que esta apuntando a nuestro formulario de iniciar seccion

   });

   //si necesita estar logeado para poder funcionar
 Route::middleware('admin-logueado:1')->group(function() {
     Route::get('/home',[AdminController::class,'home'])->name('home');// la ruta del home
     Route::get('/logout',[AdminController::class,'logout'])->name('logout');
   });

});



