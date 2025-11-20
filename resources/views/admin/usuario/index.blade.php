
@extends('Layouts.plantilla')
@section('titulo', 'usuario') {{--   tenemos que traer el titulo, primero tenemos ir en la plantilla agregar un codigo  --}}
@section('css')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/v/dt/dt-2.1.8/datatables.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">


@endsection

@section('contenido')

  <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Lista de Usuario
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" // aca se pone el bs ya que es el bootstrap 5 requiere por es la utilma version
                        data-bs-target="#agregarusuariomodal">
                            Agregar Nuevo Usuario
                        </button>
                    </h1>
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

                </div>

                <div class="card-body">
                    <table class="table table-hover" id="usuarios">
                        <thead style="text-align:center">
                            <tr style="text-align: center">
                                <th style="text-align:center">N°</th>
                                <th style="text-align:center">Nombre</th>
                                <th style="text-align:center">Email</th>
                                <th style="text-align:center">Rol</th>
                                <th style="text-align:center">Fecha_Registro</th>
                                <th style="text-align:center">Acciones</th>
                            </tr>
                        </thead>

                     <tbody style="text-align:center">
                        @php
                            $contador=1;
                        @endphp
                        @foreach ($user as $us )
                        <tr id="user-row-{{ $us->id }}" style="text-align:center">
                            <td style="text-align:center">{{ $contador++ }}</td>
                            <td style="text-align:left">{{ $us->name }}</td>
                            <td style="text-align:center">{{ $us->email }}</td>
                            <td style="text-align:center">
                                <span class="badge bg-primary"> {{ $us->tipo->nombre }}</span>


                            </td>
                            <td style="text-align:center">

                                {{ $us->created_at->format('Y-m-d') }}

                                </td> {{--  con eso hacemos que nos traiga la feche menos la hora  --}}
                            <td style="text-align:center">

                                <button type="button" class="ver btn btn-sm btn-info"
                                            data-id="{{ $us->id }}"><i class="fas fa-eye"></i> </button>




                                <button type="button" class="editar btn btn-sm btn-warning"data-bs-toggle="modal"
                                 data-bs-target="#exampleModal" data-id="{{ $us->id }}">

                                            <i class="fas fa-user-edit"></i>
                                </button>

                                @if ((auth()->user()->id_tipo===1||  auth()->user()->id_tipo=== 2) && $us->id_tipo !==1)
                                <button type="button" data-id="{{ $us->id }}"
                                    class="eliminar btn btn-sm btn-danger">
                                    <i class="fas fa-user-minus"></i>
                                </button>
                                @endif

                            </td>

                        </tr>
                        @endforeach
                     </tbody>
                 </table>
            </div>

            </div>
        </div>
        </section>


        <div class="modal fade" id="agregarusuariomodal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Crear Nuevo Usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('saveuser') }}" method="POST">
                            @csrf
                            <div class="form-group m-2">
                                <label for="nombre">Nombre Completo</label>
                                <input type="text" name="nombre" class="form-control"
                                    placeholder="Ingrese el nombre del usuario" required>
                            </div>

                            <div class="form-group m-2">
                                <label for="email">Correo Electronico</label>
                                <input type="email" name="email" class="form-control"
                                    placeholder="Ingrese el correo electronico" required>
                            </div>

                            <div class="form-group m-2">
                                <label for="password">Contraseña</label>
                                <input type="password" name="password" class="form-control" placeholder="Ingrese la contraseña"
                                    required>
                            </div>

                            <div class="form-group m-2">
                                <label for="rol">Tipo de usuario</label>
                                <select name="id_tipo" id="id_tipo" class="form-control select2" style="width: 100%">
                                    <option value="">Selecionar</option>
                                    @foreach ($tipousuario as $tip)
                                        <option value="{{ $tip->id }}">{{ $tip->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>



        <div class="modal fade" id="verusuariomodal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header card-info">
                        <h5 class="modal-title" id="exampleModalLabel">Ver Datos del Usuario</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Nombre: </strong><span id="verNombre"></span></p>
                        <p><strong>Email: </strong><span id="verEmail"></span></p>
                        <p><strong>Rol: </strong><span id="verRol" class="badge bg-danger"></span></p>
                        <p><strong>Fecha de Registro: </strong><span id="verFechaRegistro"></span></p>
                    </div>
                </div>
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
              <div class="modal-content">
                <!-- Encabezado del Modal -->
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Editar Usuario</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Cuerpo del Modal -->
                <div class="modal-body">
                  <form action="{{ route('editar_usuario') }}" method="POST">
                    @csrf
                    <!-- Campo oculto para el ID del usuario -->
                    <input type="hidden" name="iduser" id="iduser">

                    <!-- Campo para el nombre del usuario -->
                    <div class="form-group mb-3">
                      <label for="username">Nombre Completo</label>
                      <input type="text" class="form-control" id="username" name="username" required>
                    </div>

                    <!-- Campo para el correo del usuario -->
                    <div class="form-group mb-3">
                      <label for="useremail">Correo Electrónico</label>
                      <input type="email" class="form-control" id="useremail" name="useremail" required>
                    </div>

                    <!-- Campo para el tipo de usuario -->
                    <div class="form-group mb-3">
                      <label for="rol">Tipo de Usuario</label>
                      <select name="id_tipo_edit" id="id_tipo_edit" class="form-control select2" style="width: 100%">
                        <option value="">Seleccionar</option>
                        @foreach ($tipousuario as $tip)
                          <option value="{{ $tip->id }}">{{ $tip->nombre }}</option>
                        @endforeach
                      </select>
                    </div>
                </div>

                <!-- Pie del Modal -->
                <div class="modal-footer">
                  <button type="submit"  id="btnActualizar" class="btn btn-primary w-100">Actualizar Datos</button>
                </div>
            </form>
              </div>
            </div>
          </div>






@endsection

@section('js')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.datatables.net/v/dt/dt-2.1.3/datatables.min.js"></script>
        <script src="https://kit.fontawesome.com/6ee78efb87.js" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <script>
        {{--  aca le estamos diciendo  que le lea todo el documento index  --}}
        $(document).ready(function() {


            $('#id_tipo').select2()
            $('#id_tipo_edit').select2()

            $('#usuarios').DataTable({
                "language": {
                    "url": "https://cdn.datatables.net/plug-ins/1.11.4/i18n/es_es.json"
                }



    });


           {{--   $(document).on('click','.ver', function(){
                var userId=$(this).data('id');
                alert (userId);

                var URL  ="{{ route('verusuario',['id'=>':id']) }}";
                URL = URL.replace(':id',userId);

                $.ajax({
                    url: URL,
                    type: 'GET',
                    success: function(data) {
                        console.log(data);
                       $('#verNombre').text(data.name);
                       $('#verEmail').text(data.email);
                       $('#verRol').text(data.tipo.nombre);
                       var fecharegistro = new Date(data.created_at);

                       var options ={
                         year: 'numeric',
                         month: 'long',
                         day: 'numeric',
                         hour: 'numeric',
                         minute: 'numeric',
                         second: 'numeric',
                         timeZone: 'America/Lima'
                       };

                        var fechaformateada = fecharegistro.tolocaleDateString('es_Es',options);

                        $('#verFechaRegistro').text(fechaformateada);


                        $('#verusuariomodal').modal('show');

                    },
                    error: function(error) {
                        console.log(error);
                    }
                })
            })  --}}

            $(document).on('click', '.ver', function () {
                var userId = $(this).data('id'); // Obtener el ID del usuario


                // Reemplazar el placeholder ':id' con el ID real del usuario
                var URL = "{{ route('verusuario', ['id' => ':id']) }}".replace(':id', userId);

                // Realizar la solicitud AJAX
                $.ajax({
                    url: URL, // URL generada dinámicamente
                    type: 'GET', // Método GET
                    success: function (data) {
                        console.log(data); // Mostrar los datos recibidos en la consola (para pruebas)

                        // Actualizar los campos del modal con los datos del usuario
                        $('#verNombre').text(data.name);
                        $('#verEmail').text(data.email);
                        $('#verRol').text(data.tipo.nombre);

                        // Formatear la fecha de registro
                        var fecharegistro = new Date(data.created_at); // Convertir la fecha en objeto Date

                        // Opciones para formatear la fecha
                        var options = {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: 'numeric',
                            minute: 'numeric',
                            second: 'numeric',
                            timeZone: 'America/Lima' // Cambiar según tu zona horaria
                        };

                        // Asegúrate de que el método esté correctamente escrito
                        var fechaformateada = fecharegistro.toLocaleDateString('es-ES', options);

                        // Mostrar la fecha formateada en el modal
                        $('#verFechaRegistro').text(fechaformateada);

                        // Mostrar el modal
                        $('#verusuariomodal').modal('show');
                    },
                    error: function (error) {
                        console.error(error); // Mostrar el error en la consola para depuración
                        alert('Ocurrió un error al obtener los datos del usuario.');
                    }
                });
            });




            $(document).on('click','.editar', function(){
                var userId=$(this).data('id');

                var URL  ="{{ route('editarus',['id'=>':id']) }}";
                URL = URL.replace(':id',userId);


                $.ajax({
                    url: URL,
                    type: 'GET',
                    success: function(data) {
                        console.log(data);
                       $('#iduser').val(data.id);
                       $('#username').val(data.name);
                       $('#useremail').val(data.email);
                       $('#id_tipo_edit').val(data.id_tipo).trigger('change');

                       toastr.success('Datos cargados correctamente.', '¡Éxito!');
                    },
                    error: function(error) {
                        // Si hay un error en la solicitud, muestra una notificación de error
                        toastr.error('Hubo un problema al cargar los datos.', 'Error');
                    }



                });
            });





            $(document).on('click', '.eliminar', function() {
                var userId = $(this).data('id');

                // Construir la URL con el ID del usuario
                var URL = "{{ route('eliminar', ['id' => ':id']) }}";
                URL = URL.replace(':id', userId);

                // Mostrar la alerta de confirmación con SweetAlert
                Swal.fire({
                    title: '¿Estás seguro de eliminar este usuario?',
                    text: "Una vez eliminado, no podrá recuperar este usuario!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, eliminarlo!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Realizar la solicitud AJAX para eliminar el usuario
                        $.ajax({
                            url: URL,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(data) {
                                console.log(data);
                                if (data.success) {
                                    Swal.fire(
                                        'Eliminado!',
                                        data.message,
                                        'success'
                                    );

                                    $('#user-row-'+userId).remove();
                                    // Aquí puedes agregar código para actualizar la interfaz, como eliminar el usuario de la lista.
                                } else {
                                    Swal.fire(
                                        'Error!',
                                        data.message,
                                        'error'
                                    );
                                }
                            },
                            error: function(error) {
                                console.log(error);
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error al eliminar el usuario',
                                    text: 'No se pudo eliminar el usuario.'
                                });
                            }
                        });
                    }
                });
            });


 });
    </script>

@endsection
