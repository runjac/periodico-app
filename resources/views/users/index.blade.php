@extends('include.template')

@section('content')
    @php
        $rol = Auth::user()->rol;
    @endphp
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-info text-white me-2">
                <i class="mdi mdi-account-circle"></i>
            </span> Usuarios
        </h3>
        <nav aria-label="breadcrumb" class="d-flex align-items-center gap-2">
            @if ($rol && tienePermiso($rol, 'Usuarios', 'registrar'))
                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal-2">Nuevo<i
                        class="mdi mdi-play-circle ms-1"></i></button>
            @endif
            {{-- <button class="btn btn-danger btn-sm dropdown-toggle" type="button" id="tutorialDropdown"
                data-bs-toggle="dropdown" aria-expanded="false">
                Tutoriales
            </button>
            <ul class="dropdown-menu" aria-labelledby="tutorialDropdown">
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                        data-bs-target="#modalTutorialListar">Listar</a>
                </li>
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                        data-bs-target="#modalTutorialCrear">Crear</a>
                </li>
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                        data-bs-target="#modalTutorialEditar">Editar</a>
                </li>
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                        data-bs-target="#modalTutorialEliminar">Eliminar</a>
                </li>
            </ul> --}}
        </nav>

    </div>

    <div class="row">
        <div class="card shadow" bis_skin_checked="1">
            <div class="card-body" bis_skin_checked="1">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Lista de usuarios</h4>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-success btn-sm" onclick="exportToExcel()">
                            <i class="mdi mdi-file-excel"></i> Excel
                        </button>
                        <button type="button" class="btn btn-info btn-sm" onclick="exportToCSV()">
                            <i class="mdi mdi-file-delimited"></i> CSV
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="exportToPDF()">
                            <i class="mdi mdi-file-pdf"></i> PDF
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="captureTable()">
                            <i class="mdi mdi-camera"></i> Captura
                        </button>
                    </div>
                </div>
                <div class="row" bis_skin_checked="1">
                    <div class="col-12" bis_skin_checked="1">
                        <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer"
                            bis_skin_checked="1">
                            <div class="row" bis_skin_checked="1">
                            </div>
                            <div class="row" bis_skin_checked="1">
                                <div class="col-sm-12" bis_skin_checked="1">
                                    <div class="table-responsive">
                                        <table id="order-listing" class="table dataTable no-footer"
                                            aria-describedby="order-listing_info">
                                            <thead>
                                                <tr>
                                                    <th class="sorting sorting_asc" tabindex="0"
                                                        aria-controls="order-listing" rowspan="1" colspan="1"
                                                        aria-sort="ascending"
                                                        aria-label="Order #: activate to sort column descending"
                                                        style="width: 118.125px;background:#f5f5f5;">Orden #</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Purchased On: activate to sort column ascending"
                                                        style="width: 184.828px;background:#f5f5f5;">Nombre</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Customer: activate to sort column ascending"
                                                        style="width: 138.5px;background:#f5f5f5;">Correo</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Ship to: activate to sort column ascending"
                                                        style="width: 115.641px;background:#f5f5f5;">Rol</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Base Price: activate to sort column ascending"
                                                        style="width: 145.609px;background:#f5f5f5;">Foto</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Actions: activate to sort column ascending"
                                                        style="width: 126.938px;background:#f5f5f5;">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($users as $user)
                                                    @if (Auth::check() && Auth::id() != $user->id)
                                                        <tr class="odd">
                                                            <td class="sorting_1">{{ $loop->iteration }}</td>
                                                            <td>{{ $user->name }}</td>
                                                            <td>{{ $user->email }}</td>
                                                            <td>{{ $user->rol }}</td>
                                                            <td>
                                                                <img src="{{ asset('images/usuarios/' . $user->photo) }}"
                                                                    alt="{{ $user->name }}"
                                                                    style="width: 50px; height:50px; border-radius:0px;">
                                                            </td>

                                                            <td
                                                                style="display: flex;align-items: flex-start;gap:10px;padding-bottom:20px;">
                                                                @if ($rol && tienePermiso($rol, 'Usuarios', 'eliminar'))
                                                                    <form
                                                                        action="{{ route('Usuarios.destroy', $user->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button"
                                                                            class="btn btn-danger p-2 deleteuser">Eliminar</button>
                                                                    </form>
                                                                @endif
                                                                @if ($rol &&tienePermiso($rol, 'Usuarios', 'editar'))
                                                                    <button type="button"
                                                                        class="btn btn-info p-2 editUserButton"
                                                                        data-id="{{ $user->id }}">Editar</button>
                                                                @endif
                                                            </td>

                                                        </tr>
                                                    @endif
                                                @endforeach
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


    @extends('users.create')
    @extends('users.edit')
    @extends('users.tutoriales')
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            $("#createUserForm").submit(function(e) {
                e.preventDefault();
                $(".error-message").text("");

                let formData = new FormData(this);

                Swal.fire({
                    title: 'Guardando...',
                    text: 'Por favor, espera.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('Usuarios.store') }}", // Asegúrate de que esta ruta esté correcta
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Éxito',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            $(`[data-error="${key}"]`).text(value[0]);
                        });
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: "Revisa los datos ingresados",
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                });
            });
        });
    </script>


    <script>
        $(document).ready(function() {
            // Abrir el modal y cargar los datos del usuario
            $('.editUserButton').click(function() {
                var userId = $(this).data('id');
                $.ajax({
                    url: '{{ route('Usuarios.show', '') }}/' + userId,
                    type: "GET",
                    success: function(response) {
                        $('#user_id').val(response.id);
                        $('#editName').val(response.name);
                        $('#editEmail').val(response.email);
                        $('#editPassword').val(response.password);
                        $('#editRol').val(response.rol);
                        $('#editUserModal').modal('show');
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });

            // Enviar el formulario de edición
            $('#editUserForm').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var userId = $('#user_id').val();

                Swal.fire({
                    title: 'Guardando...',
                    text: 'Por favor, espera.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '{{ route('Usuarios.update', '') }}/' +
                        userId, // Asegúrate que esta ruta esté correcta
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Éxito',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            $(`[data-error="${key}"]`).html(value[0]);
                        });
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: "Revisa los datos ingresados",
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                });
            });

        });
    </script>

    <script>
        $(document).ready(function() {
            $('.deleteuser').click(function() {
                let form = $(this).closest("form");
                Swal.fire({
                    title: "¿Estás seguro?",
                    text: "Esta acción no se puede deshacer.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#dc3545",
                    cancelButtonColor: "#6c757d",
                    confirmButtonText: "Sí, eliminar",
                    cancelButtonText: "Cancelar",
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Guardando...',
                            text: 'Por favor, espera.',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        $.ajax({
                            url: form.attr("action"),
                            type: "POST",
                            data: form.serialize(),
                            success: function(response) {
                                Swal.fire({
                                    title: "Eliminado",
                                    text: response.message,
                                    icon: "success",
                                    timer: 2000,
                                    showConfirmButton: false
                                });

                                $('#order-listing').DataTable().row(form.closest("tr"))
                                    .remove().draw();
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    title: "Error",
                                    text: xhr.responseJSON.message ||
                                        "No se pudo eliminar el usuario.",
                                    icon: "error"
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>

    {{-- Scripts para exportaciones --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        // Exportar a Excel
        function exportToExcel() {
            // Obtener la tabla filtrada visible
            const table = document.getElementById('order-listing');
            
            // Crear una copia de la tabla solo con las filas visibles
            const visibleTable = table.cloneNode(true);
            const tbody = visibleTable.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));
            
            // Remover filas ocultas (DataTable las oculta con display: none)
            rows.forEach(row => {
                if (row.style.display === 'none') {
                    row.remove();
                }
            });
            
            // Remover la columna de acciones (última columna) y la columna de foto
            const headers = visibleTable.querySelectorAll('thead th');
            const photoColumnIndex = 4; // Columna de foto
            const actionsColumnIndex = headers.length - 1; // Última columna (acciones)
            
            // Remover headers
            if (headers[actionsColumnIndex]) headers[actionsColumnIndex].remove();
            if (headers[photoColumnIndex]) headers[photoColumnIndex].remove();
            
            // Remover celdas de las filas
            const dataRows = visibleTable.querySelectorAll('tbody tr');
            dataRows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells[actionsColumnIndex]) cells[actionsColumnIndex].remove();
                if (cells[photoColumnIndex]) cells[photoColumnIndex].remove();
            });
            
            const workbook = XLSX.utils.table_to_book(visibleTable, {sheet: "Usuarios"});
            const fileName = `usuarios_${new Date().toISOString().slice(0,10)}.xlsx`;
            XLSX.writeFile(workbook, fileName);
            
            Swal.fire({
                icon: 'success',
                title: 'Excel generado',
                text: 'El archivo Excel se ha descargado correctamente',
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Exportar a CSV (usando backend)
        function exportToCSV() {
            Swal.fire({
                title: 'Generando CSV...',
                text: 'Por favor, espera.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Obtener filtros actuales
            const searchValue = document.querySelector('input[type="search"]')?.value || '';
            const url = new URL('{{ route("users.excel") }}', window.location.origin);
            if (searchValue) {
                url.searchParams.append('search', searchValue);
            }

            window.open(url.toString(), '_blank');
            
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'CSV generado',
                    text: 'El archivo CSV se ha descargado correctamente',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 1000);
        }

        // Exportar a PDF
        function exportToPDF() {
            Swal.fire({
                title: 'Generando PDF...',
                text: 'Por favor, espera.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Obtener filtros actuales
            const searchValue = document.querySelector('input[type="search"]')?.value || '';
            const url = new URL('{{ route("users.pdf") }}', window.location.origin);
            if (searchValue) {
                url.searchParams.append('search', searchValue);
            }

            window.open(url.toString(), '_blank');
            
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'PDF generado',
                    text: 'El archivo PDF se ha abierto en una nueva pestaña',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 1000);
        }

        // Capturar tabla como imagen
        function captureTable() {
            const tableContainer = document.querySelector('.table-responsive');
            
            Swal.fire({
                title: 'Generando captura...',
                text: 'Por favor, espera.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            html2canvas(tableContainer, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#ffffff'
            }).then(canvas => {
                Swal.close();
                
                // Crear enlace de descarga
                const link = document.createElement('a');
                link.download = `tabla_usuarios_${new Date().toISOString().slice(0,10)}.png`;
                link.href = canvas.toDataURL();
                link.click();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Captura realizada',
                    text: 'La imagen se ha descargado correctamente',
                    timer: 2000,
                    showConfirmButton: false
                });
            }).catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo generar la captura'
                });
            });
        }
    </script>
@endsection
