@extends('Layouts.plantilla')
@section('title', 'Atributos | Inevt')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/v/dt/dt-2.1.8/datatables.min.css" rel="stylesheet">

@endsection

@section('contenido')

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1> <i class="fas fa-sitemap"></i> Gestion de Atributos</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-pills">
                                <li class="nav-item">
                                    <a href="#laboratorio" class="nav-link active" data-toggle="tab">
                                        Laboratorio

                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="#tipo" class="nav-link" data-toggle="tab">
                                        Tipo
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="#presentacion" class="nav-link"data-toggle="tab">
                                        Presentacion
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="card-body">
                            <div class="tab-content">
                                <div class="tab-pane active" id="laboratorio">
                                    <div class="card card-secondary">
                                        <div class="card-header">

                                            <h3 class="card-title" style="margin-bottom: 0px;">laboratorio
                                                <button class="btn btn-info float-right" style="margin-left: 10px;"
                                                data-toggle="modal" data-target="#Crearlaboratorio">
                                                    <i class="fas fa-plus"></i> Nuevo Laboratorio
                                                </button>
                                            </h3>
                                        </div>
                                        <div class="card-body table-responsive">
                                            <table class="table table-hover" id="laboratorioTable">
                                                <thead>
                                                    <tr>
                                                        <td style="text-align:center">#</td>
                                                        <td style="text-align:left">Nombre</td>
                                                        <td style="text-align:center">Foto</td>
                                                        <td style="text-align:center">Acciones</td>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane " id="tipo">
                                    <div class="card card-success">
                                        <div class="card-header">

                                            <h3 class="card-title" style="margin-bottom: 0px;">Tipo
                                                <button class="btn btn-info float-right" style="margin-left: 10px;"
                                                data-toggle="modal" data-target="#CrearTipo">
                                                    <i class="fas fa-plus"></i> Nuevo Tipo
                                                </button>
                                            </h3>
                                        </div>
                                        <div class="card-body">
                                            <table id="TipoTable" class="table table-hove">
                                                <thead>
                                                    <td>#</td>
                                                    <td>Nombre</td>
                                                    <td>Acciones</td>
                                                </thead>
                                            </table>
                                            <tbody>

                                            </tbody>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane " id="presentacion">
                                    <div class="card card-info">
                                        <div class="card-header">

                                            <h3 class="card-title">Presentacion
                                                <button class="btn btn-success float-right" style="margin-left: 10px;"
                                                data-toggle="modal" data-target="#CrearPresentacion">
                                                    <i class="fas fa-plus"></i> Nueva Presentacion
                                                </button>
                                            </h3>
                                        </div>
                                        <div class="card-body">
                                            <table id="PresentacionTable" class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <td>#</td>
                                                        <td>Nombre</td>
                                                        <td>Acciones</td>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>

    <!-- Modales de  laboratorio -->
    <!-- Modal crear laboratorio -->
<div class="modal fade" id="Crearlaboratorio">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Agregar Laboratorio</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="{{ route('crearlaborat') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="laboratorio">Laboratorio</label>
                <input type="text" class="form-control" id="nombrelaboratorio" name="nombrelaboratorio" placeholder="Nombre del laboratorio">
            </div>
            <div class="form-group text-center">
                <div style="display: flex; justify-content:center" >
                    <img src="{{ asset('img/3342177.png') }}" alt="" id="preview"
                    style="width: 100px; height: 100px; object-fit:cover; border-radius:550%; display:none">
                </div>
            </div>

            <div class="form-group">
                <label for="foto">Imagen del laboratorio</label>
                <input type="file" class="form-control" id="foto" name="foto" accept="image/*"
                 onchange="previewImage(event)">
            </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary w-100">Guardar</button>
      </div>
    </form>
    </div>
  </div>
</div>


<!-- Modal editar laboratorio -->
<div class="modal fade" id="editarlaboratorio">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Editar Laboratorio</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <form id="formeditarlaboratorio" enctype="multipart/form-data">
            @csrf

            <input type="hidden" id="id_laboratorio" name="id">
            <div class="form-group">
                <label for="edit_nombre">Laboratorio</label>
                <input type="text" class="form-control" id="edit_nombre" name="edit_nombre" placeholder="Nombre del laboratorio">
            </div>
            <div class="form-group text-center">
                <div style="display: flex; justify-content:center">
                    <img src="{{ asset('img/3342177.png') }}" alt="" id="fotoPreview"
                    style="width: 100px; height: 100px; object-fit:cover; border-radius:550%; display:none">
                </div>
            </div>

            <div class="form-group">
                <label for="foto">Imagen del laboratorio</label>
                <input type="file" class="form-control" id="edit_foto" name="edit_foto" accept="image/*">
            </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary w-100">Guardar Cambios</button>
      </div>
    </form>
    </div>
  </div>
</div>

<--  modales de tipo -->
<div class="modal fade" id="CrearTipo">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Agregar Tipo</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formCrearTipo" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="nombreTipo">Laboratorio</label>
                        <input type="text" class="form-control" id="nombreTipo" name="nombreTipo" placeholder="Nombre del Tipo">
                    </div>
                 <!-- Cierra el formulario aquí -->
            </div>
            <div class="modal-footer">
                <button type="submit" form="formCrearTipo" class="btn btn-primary w-100">Guardar</button>
            </div>
        </form>
        </div>
    </div>
</div>


<!-- Modales de tipo editar -->
<div class="modal fade" id="editarTipo">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <!-- Encabezado del Modal -->
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar Tipo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </button>
            </div>

            <!-- Cuerpo del Modal -->
            <div class="modal-body">
                <form id="formEditarTipo" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="EditarnombreTipo">Laboratorio</label>
                        <input type="text" class="form-control" id="EditarnombreTipo" name="EditarnombreTipo" placeholder="Nombre del Tipo">
                        <input type="hidden" name="id_tipo" id="id_tipo">
                    </div>
                </form>
            </div>

            <!-- Pie del Modal -->
            <div class="modal-footer">
                <button type="submit" form="formEditarTipo" class="btn btn-primary w-100">Guardar</button>
            </div>
        </div>
    </div>
</div>

<--  modales de presentacion -->

<div class="modal fade" id="CrearPresentacion">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Agregar Presentación</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formCreaPresentacion" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="nombreTipo">Nombre</label>
                        <input type="text" class="form-control" id="nombrePresentacion" name="nombrePresentacion"
                        placeholder="Nombre de la Presentacion">
                    </div>
                <!-- Cierra el formulario aquí -->
            </div>
            <div class="modal-footer">
                <button type="submit"  class="btn btn-primary w-100">Guardar</button>
            </div>
        </form>
        </div>
    </div>
</div>


<!-- Modales de presentacion editar -->
<div class="modal fade" id="editarpresentacion">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <!-- Encabezado del Modal -->
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Editar Presentacion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </button>
            </div>

            <!-- Cuerpo del Modal -->
            <div class="modal-body">
                <form id="formeditarPre" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="nombreTipo">Presentacion</label>
                        <input type="text" class="form-control" id="EditarnombrePre" name="EditarnombrePre">
                        <input type="hidden" name="id_presentacion" id="id_presentacion">
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100">Guardar</button>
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
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> {{--  esto es opcionales  --}}
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

        <script>

        function previewImage(event){
            const file = event.target.files[0];
            const preview = document.getElementById('preview');

         if (file) {
                 const reader = new FileReader();
                 reader.onload = function(e) {
                     preview.src = e.target.result;
                     preview.style.display = 'block';
                 }
                 reader.readAsDataURL(file);
             } else {
                 preview.src = "{{ asset('img/3342177.png') }}";
                 preview.style.display = 'none';
             }

 }




        $(document).ready(function () {
            var laboratorioTable = $('#laboratorioTable').DataTable({});


            recargarTabla();
            function recargarTabla() {
                var URL = "{{ route('listarlaboratorios') }}";

                $.ajax({
                    url: URL,
                    type: 'GET',
                    success: function (data) {
                        // Destruye la tabla actual para evitar conflictos
                        laboratorioTable.destroy();

                        // Limpia el contenido del cuerpo de la tabla
                        $('#laboratorioTable tbody').empty();

                        let contador = 1;

                            // Itera sobre los datos recibidos y genera las filas
                            data.lab.forEach(function (item) {
                                const fotoUrl = item.foto_url
                                    ? item.foto_url
                                    : '{{ asset("img/3342177.png") }}';

                                $('#laboratorioTable tbody').append(`
                                    <tr>
                                        <td style="text-align:center">${contador++}</td>
                                        <td style="text-align:left">${item.nombre}</td>
                                        <td style="text-align:center">
                                            <img src="${fotoUrl}" style ="width:40px; height:40px; object-fit:cover; border-radius:50%" >
                                        </td>
                                        <td style="text-align:center">

                                            <button class="editar btn btn-info"
                                            data-id="${item.id}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="eliminar btn btn-danger btn-sm"
                                             data-id="${item.id}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                `);

                          });

                        // Reinstancia DataTable
                        laboratorioTable = $('#laboratorioTable').DataTable({
                            "language": {
                                "url": "https://cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json"
                            },
                         });
                    },

                    error: function (xhr, status, error) {
                       console.log('Error'+ error);
                       console.log(status);
                       console.log(xhr);
                    },

                })
            }



            $('#laboratorioTable').on('click', '.editar', function (){
                  var labId = $(this).data('id');


                  var URL = "{{ route('datoslaboratorios', ['id'=>':id']) }}";
                  URL = URL.replace(':id', labId);


                  $.ajax({
                    url: URL,
                    type: 'GET',
                    success: function (data) {
                        if (data.success){
                            $('#edit_nombre').val(data.lab.nombre);
                            $('#fotoPreview').attr('src',  data.lab.foto_url ? data.lab.foto_url: '{{ asset("img/3342177.png") }}').show();
                            $('#editarlaboratorio').modal('show');
                            $('#id_laboratorio').val(data.lab.id);
                        }
                        else{
                            Swal.fire({
                                title: 'Error',
                                text: 'No se pudieron obtener los datos del laboratorio.',
                                icon: 'error',
                                confirmButtonText: 'Aceptar'
                            });
                        }

                    },
                    error: function (xhr, status, error) {
                        console.error('Error al cargar los datos:', error);
                        console.error('Detalles:', xhr.responseText);
                        alert('Hubo un error al cargar los datos. Intente nuevamente.');
                    },

                  })

            });



            $('#edit_foto').on('change', function(){
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#fotoPreview').attr('src', e.target.result).show();
                };
                reader.readAsDataURL(this.files[0]);

            })


            //enviar los datos a editar del laboratorio

            $('#formeditarlaboratorio').on('submit', function(e) {
                e.preventDefault(); // Previene el comportamiento predeterminado del formulario

                var formData = new FormData(this);
                var labId = $('#id_laboratorio').val();
                var URL = "{{ route('actualizarlaboratorio', ['id'=>':id']) }}";
                URL = URL.replace(':id', labId);

                $.ajax({
                    url: URL, // Ruta para procesar la edición
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        if (data.success) {
                            Swal.fire({
                                title: 'Éxito',
                                text: 'Laboratorio editado correctamente.',
                                icon: 'success',
                                confirmButtonText: 'Aceptar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    $('#editarlaboratorio').modal('hide'); // Cierra el modal
                                    recargarTabla(); // Recarga la tabla
                                }
                            });
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: 'No se pudo editar el laboratorio.',
                                icon: 'error',
                                confirmButtonText: 'Aceptar'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error en la solicitud AJAX:', error);
                        console.error('Detalles:', xhr.responseText);
                        Swal.fire({
                            title: 'Error',
                            text: 'Ocurrió un error inesperado. Intenta nuevamente.',
                            icon: 'error',
                            confirmButtonText: 'Aceptar'
                        });
                    }
                });
            });


            $('#laboratorioTable').on('click', '.eliminar', function (e){
                var labId = $(this).data('id');
                var URL = "{{ route('eliminarlaboratorio', ['id'=>':id']) }}";
                URL = URL.replace(':id', labId);
                const swalWithBootstrapButtons = Swal.mixin({
                    customClass: {
                      confirmButton: "btn btn-success",
                      cancelButton: "btn btn-danger"
                    },
                    buttonsStyling: false
                  });
                  swalWithBootstrapButtons.fire({
                    title: "Estas Seguro de eliminar este laboratorio",
                    text: "!Una vez eliminado, no podras recuperar!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "si, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true
                  }).then((result) => {

                    if (result.isConfirmed) {
                        $.ajax({
                            url: URL,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function (data) {
                                console.log(data);
                                if (data.success) {
                                    Swal.fire({
                                        title: 'Éxito',
                                        text: 'Laboratorio eliminado correctamente.',
                                        icon:'success',
                                        confirmButtonText: 'Aceptar'
                                    }).then((result) => {
                                        if (result.isConfirmed) {
                                            recargarTabla(); // Recarga la tabla
                                        }
                                    });

                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: 'No se pudo eliminar el laboratorio.',
                                        icon: 'error',
                                        confirmButtonText: 'Aceptar'
                                    });
                                }
                            },
                            error: function (xhr, status, error) {
                                console.log('Error'+error);
                                console.log(status);
                                console.log(xhr);
                            }

                        })

                    } else if (
                      /* Read more about handling dismissals below */
                      result.dismiss === Swal.DismissReason.cancel
                    ) {
                      swalWithBootstrapButtons.fire({
                        title: "Cancelled",
                        text: "Your imaginary file is safe :)",
                        icon: "error"

                    });
                    }
                });

         });



            //procesos de tipos

            $('#formCrearTipo').on('submit', function(event){
                event.preventDefault(); // Previene el comportamiento predeterminado del formulario que aga el submit pero que no refresca la vista.


                const formData = new FormData(this);
                var URL = "{{ route('crearTipoProd') }}";  //aca tenenmos que tener cuidado con poner los assets es  para traer datos de las carpetsa public alguna imagen o link

                $.ajax({
                    url: URL,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {
                        if (data.success) {
                            Swal.fire('creado!', data.message, 'success');
                            $('#crearTipoProd').modal('hiden');

                           recargarTablaTipo();
                            $('#formCrearTipo')[0].reset();

                        } else {
                            Swal.fire('Error!', data.message, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('error'+ error);
                        console.log(xhr);
                        console.log(status)
                    }


                });

            });

             var TipoTable = $('#TipoTable').DataTable({});
            recargarTablaTipo(); //esto inicializacion viene de abajo de la funcion.

            function recargarTablaTipo() {
                var URL = "{{ route('listartipo') }}";

                $.ajax({
                    url: URL,
                    type: 'GET',
                    success: function (data) {
                        // Destruye la tabla actual para evitar conflictos
                        TipoTable.destroy();

                        // Limpia el contenido del cuerpo de la tabla
                        $('#TipoTable tbody').empty();

                        let contador = 1;

                            // Itera sobre los datos recibidos y genera las filas
                            data.tip.forEach(function (item) {
                                $('#TipoTable tbody').append(`
                                    <tr id="tipo-row-${item.id}">
                                        <td style="text-align:center">${contador++}</td>
                                        <td style="text-align:left">${item.nombre}</td>

                                        <td style="text-align:center">
                                            <button class="editar btn btn-info btn-sm" data-id="${item.id}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="eliminar btn btn-danger btn-sm"
                                             data-id="${item.id}"
                                             data-nombre="${item.nombre}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                `);
                            });
                        // Reinstancia DataTable
                        TipoTable = $('#TipoTable').DataTable({
                            "language": {
                                "url": "https://cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json"
                            },
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', error);
                        console.error('Estado:', status);
                        console.error('Respuesta del servidor:', xhr.responseText);
                    }
                })
            }




            $('#TipoTable').on('click', '.editar', function (e) {
                var tipoId = $(this).data('id');

                var URL = "{{ route('editarTipo', ['id'=>':id']) }}";
                URL = URL.replace(':id', tipoId);

                $.ajax({
                    url: URL,
                    type: 'GET',
                    success: function (data) {
                        if (data.success) {
                            $('#editarTipo').modal('show');
                            $('#id_tipo').val(data.tipo.id);
                            $('#EditarnombreTipo').val(data.tipo.nombre);
                        } else {
                            Swal.fire('Error!', data.message, 'error');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.log('Error:'+error);
                        console.log(status);
                        console.log(xhr);
                    },
                });

            });




             $('#formEditarTipo').on('submit', function(event){
                event.preventDefault(); // Previene el comportamiento predeterminado del formulario que aga el submit pero que no refresca la vista.

                const formData = new FormData(this);
                const  tipoId = $('#id_tipo').val();

                var URL ="{{ route('actualizarTipo',['id' =>':id']) }}";
                URL = URL.replace(':id', tipoId);
                $.ajax({
                    url: URL,
                    type: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(data) {

                        if (data.success) {
                            Swal.fire('Actualizado!', data.message,'success');
                            $('#editarTipo').modal('hide');

                            $('#formEditarTipo')[0].reset();
                            recargarTablaTipo();

                        } else {
                            Swal.fire('Error!', data.message, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('error'+ error);
                        console.log(xhr);
                        console.log(status)
                    }
                });
            });


            $('#TipoTable').on('click', '.eliminar', function (e) {

                var tipoId = $(this).data('id');
                var nombre = $(this).data('nombre');

                var URL = "{{ route('eliminarTipo', ['id' => ':id']) }}";
                URL = URL.replace(':id', tipoId);

                Swal.fire({
                    title: `¿Estás seguro de eliminar el tipo "${nombre}"?`,
                    text: "Esta acción es irreversible!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, eliminar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: URL,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                            },
                            success: function (data) {
                                if (data.success) {
                                    Swal.fire('Eliminado!', data.message,'success');
                                    recargarTablaTipo();
                                } else {
                                    Swal.fire('Error!', data.message, 'error');
                                }
                            },
                            error: function (xhr, status, error) {
                                console.error('Error: ' + error);
                                console.error('Status: ' + status);
                                console.error(xhr);
                            }
                        });
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        Swal.fire(
                            'Cancelado',
                            'El tipo no fue eliminado :)',
                                    'error'
                                );

                            }

                        });


                    });


                    //presentacion
            $('#formCreaPresentacion').on('submit', function(event){
                    event.preventDefault(); // Previene el comportamiento predeterminado del formulario que aga el submit pero que no refresca la vista.


                        const formData = new FormData(this);
                        var URL = "{{ route('crearPresentacion') }}";  //aca tenenmos que tener cuidado con poner los assets es  para traer datos de las carpetsa public alguna imagen o link

                        $.ajax({
                            url: URL,
                            type: 'POST',
                            data: formData,
                            contentType: false,
                            processData: false,
                            success: function(data) {
                                if (data.success) {
                                    Swal.fire('creado!', data.message, 'success');
                                    $('#crearPresentacion').modal('hiden');

                                    recargarTablaPresentacion();
                                    $('#formCrearPresentacion')[0].reset();

                                } else {
                                    Swal.fire('Error!', data.message, 'error');
                                }
                            },
                            error: function(xhr, status, error) {
                                console.log('error'+ error);
                                console.log(xhr);
                                console.log(status)
                            }

                        })
                    });



             var PresentacionTable = $('#PresentacionTable').DataTable({});
                    recargarTablaPresentacion(); //esto inicializacion viene de abajo de la funcion.

                    function recargarTablaPresentacion() {


                        var URL = "{{ route('listarPresentacion') }}";

                        $.ajax({
                            url: URL,
                            type: 'GET',
                            success: function (data) {
                                // Destruye la tabla actual para evitar conflictos
                                PresentacionTable.destroy();

                                // Limpia el contenido del cuerpo de la tabla
                                $('#PresentacionTable tbody').empty();

                                let contador = 1;

                                    // Itera sobre los datos recibidos y genera las filas
                                    data.pre.forEach(function (item) {
                                        $('#PresentacionTable tbody').append(`
                                            <tr id="tipo-row-${item.id}">
                                                <td style="text-align:center">${contador++}</td>
                                                <td style="text-align:left">${item.nombre}</td>

                                                <td style="text-align:center">
                                                    <button class="editar btn btn-info btn-sm" data-id="${item.id}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="eliminar btn btn-danger btn-sm"
                                                     data-id="${item.id}"
                                                     data-nombre="${item.nombre}">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        `);
                                    });
                                // Reinstancia DataTable
                                PresentacionTable = $('#PresentacionTable').DataTable({
                                    "language": {
                                        "url": "https://cdn.datatables.net/plug-ins/1.13.1/i18n/es-ES.json"
                                    },
                                });
                            },
                            error: function (xhr, status, error) {
                                console.error('Error:', error);
                                console.error('Estado:', status);
                                console.error('Respuesta del servidor:', xhr.responseText);
                            }
                        })
                    }


                    $('#PresentacionTable').on('click', '.editar', function (e) {
                        var preId = $(this).data('id');

                        var URL = "{{ route('editarPresentacion', ['id'=>':id']) }}";
                        URL = URL.replace(':id', preId);

                        $.ajax({
                            url: URL,
                            type: 'GET',
                            success: function (data) {
                                if (data.success) {
                                    $('#editarpresentacion').modal('show');
                                    $('#id_presentacion').val(data.pre.id);
                                    $('#EditarnombrePre').val(data.pre.nombre);
                                } else {
                                    Swal.fire('Error!', data.message, 'error');
                                }
                            },
                            error: function (xhr, status, error) {
                                console.log('Error:'+error);
                                console.log(status);
                                console.log(xhr);
                            },
                        });

                    });




                    $('#formeditarPre').on('submit', function(event){
                        event.preventDefault();
                        const formData = new FormData(this);
                        const  preId = $('#id_presentacion').val();

                        var URL ="{{ route('actualizarPresentacion',['id' =>':id']) }}";
                        URL = URL.replace(':id', preId);
                        $.ajax({
                            url: URL,
                            type: 'POST',
                            data: formData,
                            contentType: false,
                            processData: false,
                            success: function(data) {

                                if (data.success) {
                                    Swal.fire('Actualizado!', data.message,'success');
                                    $('#editarpresentacion').modal('hide');

                                    recargarTablaPresentacion();

                                    $('#formeditarPre')[0].reset();




                                } else {
                                    Swal.fire('Error!', data.message, 'error');
                                }
                            },
                            error: function(xhr, status, error) {
                                console.log('error'+ error);
                                console.log(xhr);
                                console.log(status)
                            }
                        });
                    });


                    $('#PresentacionTable').on('click', '.eliminar', function (e) {

                        var preId = $(this).data('id');
                        var nombre = $(this).data('nombre');

                        var URL = "{{ route('eliminarPresentacion', ['id' => ':id']) }}";
                        URL = URL.replace(':id', preId);

                        Swal.fire({
                            title: `¿Estás seguro de eliminar el tipo "${nombre}"?`,
                            text: "Esta acción es irreversible!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Sí, eliminar!',
                            cancelButtonText: 'Cancelar'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: URL,
                                    type: 'POST',
                                    data: {
                                        _token: '{{ csrf_token() }}',
                                    },
                                    success: function (data) {
                                        if (data.success) {
                                            Swal.fire('Eliminado!', data.message,'success');
                                            recargarTablaPresentacion();
                                        } else {
                                            Swal.fire('Error!', data.message, 'error');
                                        }
                                    },
                                    error: function (xhr, status, error) {
                                        console.error('Error: ' + error);
                                        console.error('Status: ' + status);
                                        console.error(xhr);
                                    }
                                });
                            } else if (result.dismiss === Swal.DismissReason.cancel) {
                                Swal.fire(
                                    'Cancelado',
                                    'El tipo no fue eliminado :)',
                                            'error'
                                        );

                                    }

                                });


                            });

     });

    </script>

@endsection

