@extends('include.template')
@php
    $rol = Auth::user()->rol ?? null;
@endphp
@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-info text-white me-2">
                <i class="mdi mdi-account-group"></i>
            </span> Clientes
        </h3>
        <nav aria-label="breadcrumb" class="d-flex align-items-center gap-2">
            @if ($rol && tienePermiso($rol, 'Clientes', 'registrar'))
                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalCreateCustomer">
                    Nuevo <i class="mdi mdi-play-circle ms-1"></i>
                </button>
            @endif
            <!-- Dropdown Tutoriales -->
            {{-- <div class="dropdown">
                <button class="btn btn-danger btn-sm dropdown-toggle" type="button" id="tutorialDropdown"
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
                </ul>
            </div> --}}
        </nav>
    </div>



    <div class="row">
        <div class="card shadow">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Lista de Clientes</h4>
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
                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            <table id="order-listing" class="table dataTable no-footer">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>DNI o RUC</th>
                                        <th>Nombre O Razon Social</th>
                                        <th>Teléfono</th>
                                        <th>Dirección</th>
                                        <th>Departamento</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($customers as $customer)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $customer->dni }}</td>
                                            <td>{{ $customer->name }}</td>
                                            <td>{{ $customer->phone }}</td>
                                            <td>{{ $customer->direccion }}</td>
                                            <td>{{ $customer->departamento }}</td>
                                            <td style="display: flex; gap: 10px;align-items: flex-start;">
                                                @if ($rol && tienePermiso($rol, 'Clientes', 'eliminar'))
                                                    <form action="{{ route('Customer.destroy', $customer->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                            class="btn btn-danger p-2 deleteCustomer">Eliminar</button>
                                                    </form>
                                                @endif
                                                @if ($rol && tienePermiso($rol, 'Clientes', 'editar'))
                                                    <button type="button" class="btn btn-info p-2 editCustomerButton"
                                                        data-id="{{ $customer->id }}">
                                                        Editar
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
            </div>
        </div>
    </div>

    @include('Customers.create')
    @include('Customers.edit')
    @include('Customers.tutoriales')
@endsection

@section('script')
    {{-- consultar dni --}}
    <script>
        $(document).ready(function() {
            $('#consultDNI').on('click', function() {
                const dni = $('#dni').val();
                $(".error-message").text("");

                Swal.fire({
                    title: 'Consultando...',
                    text: 'Por favor, espera.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('consultar.dni') }}",
                    type: "GET",
                    data: {
                        dni: dni
                    },
                    success: function(response) {
                        Swal.close();
                        if (dni.length === 8) {
                            // Es DNI
                            const data = response.dniData;
                            $('#name').val(data.nombreCompleto);
                            $('#phone').val(data.telefono ?? '');
                            // Limpia campos de RUC
                            $('#direccion').val('');
                            $('#estado').val('');
                            $('#condicion').val('');
                            $('#departamento').val('');
                            $('#provincia').val('');
                            $('#distrito').val('');
                            $('#tipodocumento').val(data.tipoDocumento ?? '');
                        } else if (dni.length > 8) {
                            // Es RUC
                            const data = response.rucData;
                            $('#name').val(data.nombre); // Razón social en nombre
                            $('#phone').val(''); // Teléfono vacío
                            $('#direccion').val(data.direccion ?? '');
                            $('#estado').val(data.estado ?? '');
                            $('#condicion').val(data.condicion ?? '');
                            $('#departamento').val(data.departamento ?? '');
                            $('#provincia').val(data.provincia ?? '');
                            $('#distrito').val(data.distrito ?? '');
                            $('#tipodocumento').val(data.tipoDocumento ?? '');
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        if (xhr.status === 404) {
                            Swal.fire({
                                icon: 'error',
                                title: 'No encontrado',
                                text: 'El DNI ingresado no es válido o no se encontró.',
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Ocurrió un error al consultar el DNI.',
                            });
                        }
                    }
                });
            });
        });
    </script>

    {{-- consultar crear cliente --}}
    <script>
        $(document).ready(function() {
            $("#createCustomerForm").submit(function(e) {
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
                    url: "{{ route('Customer.store') }}",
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

    {{-- consultar eliminar --}}
    <script>
        $(document).ready(function() {
            $('.deleteCustomer').click(function() {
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
                            title: 'Eliminando...',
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
                                        "No se pudo eliminar el cliente.",
                                    icon: "error"
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
    {{-- consultar show y editar --}}
    <script>
        $(document).ready(function() {
            // Abrir el modal y cargar los datos del cliente
            $('.editCustomerButton').click(function() {
                var customerId = $(this).data('id');
                // Limpiar mensajes de error previos
                $(".error-message").text("");
                $.ajax({
                    url: '{{ route('Customer.show', '') }}/' + customerId,
                    type: "GET",
                    success: function(response) {
                        $('#editcustomer_id').val(response.id);
                        $('#editdni').val(response.dni);
                        $('#editname').val(response.name);
                        $('#editphone').val(response.phone);
                        $('#editdireccion').val(response.direccion);
                        $('#editestado').val(response.estado);
                        $('#editcondicion').val(response.condicion);
                        $('#editdepartamento').val(response.departamento);
                        $('#editprovincia').val(response.provincia);
                        $('#editdistrito').val(response.distrito);
                        $('#edittipodocumento').val(response.tipodocumento);
                        $('#editCustomerModal').modal('show');
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se pudo cargar la información del cliente.'
                        });
                    }
                });
            });

            // Enviar el formulario de edición
            $('#editCustomerForm').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var customerId = $('#editcustomer_id').val();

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
                    url: '{{ route('Customer.update', '') }}/' + customerId,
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
            
            // Remover la columna de acciones (última columna)
            const headers = visibleTable.querySelectorAll('thead th');
            const lastHeaderIndex = headers.length - 1;
            if (headers[lastHeaderIndex]) {
                headers[lastHeaderIndex].remove();
            }
            
            const dataRows = visibleTable.querySelectorAll('tbody tr');
            dataRows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells[lastHeaderIndex]) {
                    cells[lastHeaderIndex].remove();
                }
            });
            
            const workbook = XLSX.utils.table_to_book(visibleTable, {sheet: "Clientes"});
            const fileName = `clientes_${new Date().toISOString().slice(0,10)}.xlsx`;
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
            const searchValue = document.querySelector('input[type="search"]').value;
            const url = new URL('{{ route("customers.excel") }}', window.location.origin);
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
            const searchValue = document.querySelector('input[type="search"]').value;
            const url = new URL('{{ route("customers.pdf") }}', window.location.origin);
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
                link.download = `tabla_clientes_${new Date().toISOString().slice(0,10)}.png`;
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
