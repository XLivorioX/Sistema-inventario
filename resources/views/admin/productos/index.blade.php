@extends('Layouts.plantilla')
@section('title', 'Productos | Inevt')
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/v/dt/dt-2.1.8/datatables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">

@endsection
@section('contenido')

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h4>
                            <li class="fas fa-box-open"> Gestion de Productos</li>
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalcrearProducto">
                                Nuevo Producto
                            </button>
                        </h4>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="home.php">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container-fluid">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Buscar Productos</h3>

                        <div class="input-group">
                            <input type="text" class="form-control float-right" id="buscarProducto" placeholder="Buscar....">
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>


                        </div>
                    </div>

                    <div class="card-body">
                        <div id="productos" class="row d-flex align-items-stretch">

                        </div>

                    </div>

                </div>
            </div>
        </section>

        <!-- Modal crear productos -->
        <div class="modal fade" id="modalcrearProducto">
            <div class="modal-dialog modal-lg">
                <div class="modal-content ">
                    <div class="card card-success">
                        <div class="card-header">
                            <h5 class="modal-title">Nuevo Producto
                                <button class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </h5>

                            </button>
                        </div>

                        <div class="card-body">
                            <form method="POST" id="fromcrearproducto" >
                                @csrf {{--  de esta manera estaremos enviando nuestro modal a nuestro controlador  --}}
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                             <label for="nombre">Nombre</label>
                                             <input type="text" class="form-control" id="nombre_producto" name="nombre_producto" required placeholder="Ingrese el nombre del producto">
                                         </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                             <label for="nombre">Concentracion</label>
                                             <input type="text" class="form-control" id="concentracion" name="concentracion" required placeholder="Ingrese la concentracion">
                                         </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                             <label for="nombre">Adicional</label>
                                             <input type="text" class="form-control" id="adicional" name="adicional" required placeholder="Ingrese adicional">
                                         </div>
                                    </div>
                             </div>


                             <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                         <label for="precio">Precio</label>
                                         <input type="number" class="form-control"  value="1"id="precio" name="precio" required placeholder="Ingrese el precio del producto">
                                     </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                         <label for="laboratorio">Laboratorio</label>
                                         <select name="laboratorio" id="laboratorio" class="form-control select2" style="width: 100%">
                                             <option value="">Seleccione un laboratorio</option>
                                             @foreach ($lab as $item)
                                              <option value="{{$item->id }}">{{ $item->nombre }}</option>
                                              @endforeach

                                         </select>

                                     </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                         <label for="tipo">Tipo</label>
                                         <select name="tipo" id="tipo" class="form-control select2" style="width: 100%">
                                             <option value="">Seleccione un Tipo</option>
                                             @foreach ($tip as $item)
                                              <option value="{{$item->id }}">{{ $item->nombre }}</option>
                                              @endforeach

                                         </select>

                                     </div>
                                </div>



                         </div>

                         <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                     <label for="Presentacion">Presentacion</label>
                                     <select name="Presentacion" id="Presentacion" class="form-control select2" style="width: 100%">
                                         <option value="">Seleccione Presentacion</option>
                                        @foreach ($pre as $item)
                                         <option value="{{$item->id }}">{{ $item->nombre }}</option>

                                        @endforeach
                                     </select>
                                 </div>
                            </div>
                        </div>

                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-info float-right w-100">Crear</button>
                    </form>
                    </div>
                </div>
            </div>
         </div>
     </div>

        <!-- Modal cambiar foto de producto -->
    <div class="modal fade" id="cambiologo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Encabezado -->
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Cambiar foto de producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <!-- Cuerpo -->
                <div class="modal-body text-center">
                    <img id="logoactual"
                         src="/img/default.png"
                         alt="Imagen actual"
                         class="profile-user-img img-fluid img-circle mx-auto d-block">

                    <b id="nombre_logo" class="d-block mt-2"></b>

                    <form id="form-logo" enctype="multipart/form-data">
                        @csrf
                        <div class="input-group mt-3">
                            <input type="file" name="photo" class="form-control">
                            <input type="hidden" name="funcion" id="funcion">
                            <input type="hidden" name="producto_id" id="producto_id">
                        </div>
                    </form>
                </div>

                <!-- Pie -->
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary" form="form-logo">Guardar</button>
                </div>

            </div>
        </div>
    </div>

         <!-- Modal editar producto -->
         <div class="modal fade" id="modalEditarProducto">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title"> Editar Producto</h3>
                            <button class="close" data-bs-dismiss="modal" aria-label="close">
                                <span aria-hidden="true">&times;</span>

                            </button>
                        </div>
                        <div class="card-body">
                         <form id  ="formEditarProducto" method="POST">
                         @csrf
                         <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="nombre_producto">Nombre:</label>
                                    <input type="text" class="form-control" id="edit_nombre" name="edit_nombre" placeholder="Ingresa el nombre del producto">

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="concentracion">Concentracion:</label>
                                    <input type="text" class="form-control" id="edit_concentracion" name="edit_concentracion" placeholder="Ingresa la concentración del producto">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="adicion">Adicional:</label>
                                    <input type="text" class="form-control" id="edit_adicional" name="edit_adicional" placeholder="Ingresa información adicional del producto">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="precio">Precio:</label>
                                        <input type="number" class="form-control" id="edit_precio" name="edit_precio" placeholder="Ingresa el precio del producto">

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="laboratorio">Laboratorio:</label>
                                        <select class="form-control select2" name="edit_laboratorio" id="edit_laboratorio" style="width: 100%;">
                                            <option value="">Seleccione un laboratorio</option>
                                            @foreach ($lab as $laboratorio)
                                            <option value="{{ $laboratorio->id }}">{{ $laboratorio->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="tipo">Tipo:</label>
                                        <select class="form-control select2" name="edit_tipo" id="edit_tipo" style="width: 100%;">
                                            <option value="">Seleccione un tipo</option>
                                            @foreach ($tip as $tipo)
                                            <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                 <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="presentacion">Presentación:</label>
                                        <select class="form-control select2" name="edit_presentacion" id="edit_presentacion" style="width: 100%;">
                                            <option value="">Seleccione una presentación</option>
                                            @foreach ($pre as $presentacion)
                                            <option value="{{ $presentacion->id }}">{{ $presentacion->nombre }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="id_edit_prod" name="id_edit_prod">
                         </div>
                         <div class="card-footer">
                            <button type="submit" class="btn btn-info w-100">Actualizar</button>
                            </form>
                         </div>

                    </div>
                </div>
            </div>
        </div>
     </div>





     {{--  <div class="modal fade" id="cambiologo">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header text-center badge badge-success">
                    <h5>Cambiar foto de producto</h5>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <img id="logoactual" src="/img/default.png" alt="Imagen actual" class="profile-user-img img-fluid img-circle">
                    </div>
                    <div class="text-center">
                        <b id="nombre_logo">

                        </b>
                    </div>
                    <form id="form-logo" enctype="multipart/form-data">
                        @csrf
                    <div class="input-group mb-3 ml-5 mt-2">
                         <input type="file" name="photo" class="input-group">
                        <input type="hidden" name="funcion" id="funcion">
                        <input type="hidden" name="id-logo-prod" id="id-logo-prod">
                    </div>
                </div>
                        <div class="modal-footer">
                            <button  class="btn btn-outline-secondary" data-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-gradient-primary">Guardar</button>
                        </div>
                    </form>
            </div>
        </div>
    </div>
      --}}


@endsection
@section('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/v/dt/dt-2.1.3/datatables.min.js"></script>
    <script src="https://kit.fontawesome.com/6ee78efb87.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> {{--  esto es opcionales  --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>

        $(document).ready(function() {
            $('.select2').select2();
            buscar_productos();
            $('#fromcrearproducto').on('submit', function(e){
                e.preventDefault();

                const formData = new FormData(this);
                var url ="{{ route('crear_producto') }}";
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data){
                        if(data.status == 'success'){
                            $('#fromcrearproducto').trigger('reset');
                            toastr.success(data.message,'Producto Creado',{
                                closeButton: true,
                                progressBar:true

                        });




                     $('#modalcrearproducto').modal('hide');

                        } else{
                            toastr.error(data.message,'Error', {
                                closeButton: true,
                                progressBar:true,

                            });
                        }

                    },
                    error: function(xhr,error, status){
                        console.log(error);
                        console.log(status);
                        console.log(xhr.responseText);
                    }
                });


            });

            function buscar_productos(consulta=''){
                var url ="{{ route('buscar_productos') }}";
                $.ajax({
                    url: url,
                    type: 'GET',
                    data: {consulta: consulta},
                    success: function(data){
                        let template ='';

                        data.forEach(prod => {  //con el template construimos una cadenas de texto antes de mostrarlos o utilizar en algun
                          console.log(data);
                            template += `
                    <div prodId="${prod.id}"
                    prodNomb="${prod.nombre}"
                     prodPrecio="${prod.precio}"
                      prodConcent="${prod.concentracion}"
                       prodAdicional="${prod.adicional}"
                        prodLab="${prod.id_laboratorio}"
                         prodTip="${prod.id_tipo_producto}"
                          prodPrese="${prod.id_presentacion}"
                           prodAvatar="${prod.avatar}"
                            class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                        <div class="card bg-light d-flex flex-fill">
                            <div class="card-header text-muted border-bottom-0">
                            <i class="fas fa-lg fa-cubes mr-1"></i> ${prod.stock}
                            </div>
                            <div class="card-body pt-0">
                            <div class="row">
                                <div class="col-7">
                                <h2 class="lead"><b>${prod.nombre}</b></h2>
                               <h4 class="lead"><b> <li class="fas fa-coins mr-1"></li>${prod.precio}</b></h4>

                                <ul class="ml-4 mb-0 fa-ul text-muted">
                                    <li class="small"><span class="fa-li"><i class="fas fa-lg fa-mortar-pestle"></i></span> <b>Concentracion:</b> ${prod.concentracion}</li>
                                    <li class="small"><span class="fa-li"><i class="fas fa-lg fa-prescription-bottle-alt"></i></span> <b>Adicional:</b> ${prod.adicional}</li>
                                      <li class="small"><span class="fa-li"><i class="fas fa-lg fa-flask"></i></span> <b>Laboratorio:</b> ${prod.laboratorio}</li>
                                      <li class="small"><span class="fa-li"><i class="fas fa-lg fa-hospital"></i></span> <b>Tipo:</b> ${prod.tipo}</li>
                                    <li class="small"><span class="fa-li"><i class="fas fa-lg fa-pills"></i></span> <b>Presentacion:</b> ${prod.presentacion}</li>

                                </ul>
                                </div>
                                <div class="col-5 text-center">
                                <img src="${prod.avatar}" alt="user-avatar" class="img-circle img-fluid">
                                </div>
                            </div>
                            </div>
                            <div class="card-footer">
                                <div class="text-right">
                                <button class="avatar btn btn-sm bg-teal" type="button" data-toggle="modal" data=target="#cambiologo">
                                    <i class="fas fa-image"></i>
                                </button>

                                <button class="editar-prod btn btn-sm btn-success" type="button" data-bs-toggle="modal" data-bs-target="#modalEditarProducto">
                                    <i class="fas fa-pencil-alt"></i>
                                </button>

                                <button class="borrar btn btn-sm btn-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                            `;
                         });

                         $('#productos').html(template);


                    },
                    error: function(xhr,error, status){
                        console.log(error);
                        console.log(status);
                    }
                })
            }


            $(document).on('keyup','#buscarProducto', function(){       //esta parte es para que cuando buscamos el producto valla adivinando poco a poco.
                var valor = $(this).val();
                console.log(valor);
                if (valor!='') {
                    buscar_productos(valor);

                } else {
                    buscar_productos();
                }


            });


             $(document).on('click','.avatar',(e) => {
                {{--  alert('bootom') con esto podemos comprobar si nuestro datos esta funcionando.  --}}
                const elemento = $(this)[0].activeElement.parentElement.parentElement.parentElement.parentElement;

                const id =$(elemento).attr('proId');
                const nombre =$(elemento).attr('prodNomb');
                const avatar =$(elemento).attr('prodAvatar');

                $('#cambiologo').modal('show');
                $('#logoactual').attr('src', avatar);
                $('#nombre_logo').text(nombre)   ;
                $('#producto_id').val(id);

             });

             $('#form-logo').submit(e =>{
                 e.preventDefault(); //evitar que el formulario se envie normalmente

                 let formData = new FormData($('#form-logo')[0]);

                 // Revisar en consola qué datos se están enviando
                 for (let pair of formData.entries()) {
                 console.log(pair[0] + ':', pair[1]);
                 }

                 var url = "{{ route('cambiar_avatar') }}";
                 $.ajax({
                     url: url,
                     type: 'POST',
                     data: formData,
                     cache: false,
                     contentType: false,
                     processData: false,
                     dataType: 'json',
                     success: function(response) {
                        if (response.alert == 'edit'){
                            $('#logoactual').attr('src', response.ruta);
                            $('#form-logo').trigger('reset');
                            toastr.success('Imagen actualizado con éxito');
                            buscar_productos();

                            //Retraso antes de cerrar el modal
                            setTimeout( function() {
                                $('#form-logo').modal('hide');
                            }, 500);
                        }else if (response.alert == 'error'){
                            toastr.error('Error al actualizar la imagen');
                            $('#form-logo').trigger('reset');
                        }
                     },
                     error: function(xhr, error, status) {
                        //si ocurre un error, mostrara los detalle en consola

                         console.error("Error details");
                         console.error("Status: " + status);
                         console.error("Error: " + error);
                         console.error("Response Text: " + xhr.responseText);

                         //si el error es de validacion los detalle de consola
                         if (xhr.responseJSON && xhr.responseJSON.errors) {
                            //Recorremos los errores y lo mostramos con Toastr

                             $.each(xhr.responseJSON.errors, function(field, messages) {
                                //mostramos el primer error de cada campo de Toastr
                                toastr.error(messages[0]);
                             });
                         } else {
                            //si no es un error de validacion, mostramos un mensaje
                             toastr.error('Error en la solicitud. Por favor, Intentalo de nuevo');
                         }
                     }
                 });
             });

             $(document).on('click', '.editar-prod', (e)=>{

                const elemento = $(this)[0].activeElement.parentElement.parentElement.parentElement.parentElement;
               {{--   alert('hola mundo')  --}}     //con esto podemos ver si estamos bien con es botton

                const id = $(elemento).attr('proId');
                const nombre = $(elemento).attr('prodNomb');
                const precio = $(elemento).attr('prodPrecio');
                const concentracion = $(elemento).attr('prodConcent');  //todo esto del id-presentacion capturamos los datos
                const adicional = $(elemento).attr('prodAdicional');
                const laboratorio = $(elemento).attr('prodLab');
                const tipo = $(elemento).attr('prodTip');
                const presentacion = $(elemento).attr('prodPrese');

                console.log({id, nombre, precio, concentracion, adicional, laboratorio, tipo, presentacion});

                //aca capturamos los id que tenemos en los input de mi modal editar
                $('#id_edit_prod').val(id);
                $('#edit_nombre').val(nombre);
                $('#edit_precio').val(precio);
                $('#edit_concentracion').val(concentracion);
                $('#edit_adicional').val(adicional);
                $('#edit_laboratorio').val(laboratorio).trigger('change');
                $('#edit_tipo').val(tipo).trigger('change');
                $('#edit_presentacion').val(presentacion).trigger('change');

             });

             $('#formEditarProducto').on('submit', function(e) {
                 e.preventDefault();
                 const formData = new FormData(this);

                 var url = "{{ route('editar_productos') }}"

                 $.ajax({
                     url: url,
                     data: formData,
                     type: "POST",
                     processData: false,
                     contentType: false,
                     success: function(data) {
                        //si la respuesta es exitosa muentra un mensaje de Toarst
                         if(data.status === 'success'){
                            toastr.success(data.message, 'Producto Actualizado', {
                                closeButton: true, //boton para cerrar el mensaje
                                progressBar: true //Barra de progreso
                            });

                            // Refrescamos la lista de productos
                            buscar_productos();

                            // Cerramos el modal
                            $('#modalEditarProducto').modal('hide');

                         } else{
                            //si ocurre un error en el servidor, motrara un mensaje de error
                            toastr.error(data.message, 'Error', {
                                closeButton: true,
                                progressBar: true
                            });
                         }

                     },
                     error: function(xhr,status,error){
                        console.error("Error details:");
                        console.error("Status: " + status);
                        console.error("Error: " + error);
                        console.error("Response Text: " + xhr.responseText);

                     }

                 })
             });

             $(document).on('click', '.borrar', function(e){
               {{--   alert('hola');  --}} // con esto podemos ver al dar click al boton eliminar debee sali una alerta

                    const elemento = $(this).closest('[prodId]');
                    const id = elemento.attr('prodId');
                    const nombre = elemento.attr('prodNomb');
                    const avatar = elemento.attr('prodAvatar');

                    var URL = "{{ route('eliminar_producto', ['id' => ':id']) }}";
                    URL = URL.replace(':id', id);

                    //configuracion de SweetAlert
                    const swalWithBootstrapButtons = Swal.mixin({
                        customClass: {
                            confirmButton: 'btn btn-success',
                            cancelButton: 'btn btn-danger'
                        },
                        buttonsStyling: false
                    });

                    //Configuracion de eliminacion
                    swalWithBootstrapButtons.fire({
                        title: '¿Estás seguro Eliminar?' + nombre+ '?',
                        text: "No podras Recuperar el producto!",
                        imageUrl: avatar,
                        imageWidth: 100,
                        imageHeight: 100,
                        showCancelButton: true,
                        confirmButtonText: 'Sí, eliminar esto!',
                        cancelButtonText: 'No,Cancelar!',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            //Enviar la solicitud AJAX para eliminar el producto
                            $.ajax({
                                url: URL,
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}' //Token CSRF para laarvel
                                },
                                success: function(response) {
                                    console.log(response);

                                    if (response === 'borrado') {
                                        swalWithBootstrapButtons.fire(
                                            'Eliminado!',
                                            `Tu producto  ${nombre}  fue eliminado.`,
                                            'success'
                                        );

                                        buscar_productos();  // Actualizar la tabla después de la eliminación
                                    } else {
                                        swalWithBootstrapButtons.fire(
                                            '¡No se pudo borrar!',
                                            `El producto ${nombre} tiene lote activos.`,
                                            'error'
                                        );
                                    }
                                },
                                error: function() {
                                    swalWithBootstrapButtons.fire(
                                        '¡Error!',
                                        'Ocurrió un error al intentar eliminar el producto.',
                                        'error'
                                    );

                                }
                            });
                        } else if (result.dismiss === Swal.DismissReason.cancel) {
                            swalWithBootstrapButtons.fire(
                                'Cancelado',
                                'Tu producto '  + nombre +  ' está seguro :)' ,
                                'error'
                            );
                        }
                    });


             });


             
        });

    </script>

@endsection
