@extends('include.template')
@php
    $rol = Auth::user()->rol;
@endphp
@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-info text-white me-2">
                <i class="mdi mdi-account-multiple"></i>
            </span> Proveedores
        </h3>
        <nav aria-label="breadcrumb" class="d-flex align-items-center gap-2">
            @if ($rol && tienePermiso($rol, 'Proveedor', 'registrar'))
                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal-2">
                    Nuevo <i class="mdi mdi-play-circle ms-1"></i>
                </button>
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
                    <h4 class="card-title mb-0">Lista de Proveedores</h4>
                    @if ($rol && tienePermiso($rol, 'Historial', 'reporte'))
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
                    @endif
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
                                        <table id="order-listing" class="table dataTable no-footer">
                                            <thead>
                                                <tr>
                                                    <th style="width: 184.828px;background:#f5f5f5;">#</th>
                                                    <th style="width: 138.5px;background:#f5f5f5;">RUC O DNI</th>
                                                    <th style="width: 145.609px;background:#f5f5f5;">Razón Social O Nombre
                                                    </th>
                                                    <th style="width: 115.641px;background:#f5f5f5;">Dirección</th>
                                                    <th style="width: 115.641px;background:#f5f5f5;">Estado</th>
                                                    <th style="width: 115.641px;background:#f5f5f5;">Condición</th>
                                                    <th style="width: 115.641px;background:#f5f5f5;">Ubicación</th>
                                                    <th style="width: 115.641px;background:#f5f5f5;">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($suppliers as $supplier)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $supplier->ruc }}</td>
                                                        <td>{{ $supplier->razon_social }}</td>
                                                        <td>{{ $supplier->direccion }}</td>
                                                        <td>{{ $supplier->estado }}</td>
                                                        <td>{{ $supplier->condicion }}</td>
                                                        <td>{{ $supplier->distrito }}, {{ $supplier->provincia }},
                                                            {{ $supplier->departamento }}</td>
                                                        <td style="display: flex; gap: 10px;align-items: flex-start;">
                                                            @if ($rol && tienePermiso($rol, 'Proveedor', 'eliminar'))
                                                                <form
                                                                    action="{{ route('Proveedores.destroy', $supplier->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        class="btn btn-danger p-2 deleteSupplier">Eliminar</button>
                                                                </form>
                                                            @endif
                                                            @if ($rol && tienePermiso($rol, 'Proveedor', 'editar'))
                                                                <button type="button"
                                                                    class="btn btn-info p-2 editSupplierButton"
                                                                    data-id="{{ $supplier->id }}">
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
            </div>
        </div>
    </div>

    @include('suppliers.create')
    @extends('suppliers.edit')
    @extends('suppliers.tutoriales')
@endsection

@section('script')
    {{-- consultar ruc o dni --}}
    <script>
        $(document).ready(function() {
            $('#consultRUC').on('click', function() {
                const ruc = $('#ruc').val();
                $(".error-message").text("");

                if (ruc === '') {
                    $('[data-error="ruc"]').text('El RUC es obligatorio.');
                    return;
                }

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
                    url: "{{ route('consultar.ruc') }}",
                    type: "GET",
                    data: {
                        ruc: ruc
                    },
                    success: function(response) {
                        Swal.close();

                        if (response.rucData) {
                            const data = response.rucData;
                            $('#razon_social').val(data.nombre_o_razon_social);
                            $('#direccion').val(data.direccion_completa);
                            $('#departamento').val(data.departamento);
                            $('#provincia').val(data.provincia);
                            $('#distrito').val(data.distrito);
                            $('#estado').val(data.estado);
                            $('#condicion').val(data.condicion);
                        } else if (response.dniData) {
                            const data = response.dniData;
                            // Concatenar nombres y apellidos para mostrar el nombre completo
                            $('#razon_social').val(data.nombre_completo);
                            $('#direccion').val(data.direccion_completa);
                            $('#departamento').val(data.departamento);
                            $('#provincia').val(data.provincia);
                            $('#distrito').val(data.distrito);
                            $('#estado').val(data.estado);
                            $('#condicion').val(data.condicion);
                        }

                    },
                    error: function(xhr) {
                        Swal.close();
                        if (xhr.status === 404) {
                            Swal.fire({
                                icon: 'error',
                                title: 'No encontrado',
                                text: 'El RUC ingresado no es válido o no se encontró.',
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Ocurrió un error al consultar el RUC.',
                            });
                        }
                    }
                });
            });
        });
    </script>
    {{-- crear proveedor --}}
    <script>
        $(document).ready(function() {
            $("#createSupplierForm").submit(function(e) {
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
                    url: "{{ route('Proveedores.store') }}", // Asegúrate que esta ruta sea la correcta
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
    {{-- eliminar proveedor --}}
    <script>
        $(document).ready(function() {
            $('.deleteSupplier').click(function() {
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
                                        "No se pudo eliminar el proveedor.",
                                    icon: "error"
                                });
                            }
                        });
                    }
                });
            });
        });
    </script>
    {{-- show y editar proveedor --}}
    <script>
        $(document).ready(function() {
            // Abrir el modal y cargar los datos del proveedor
            $('.editSupplierButton').click(function() {
                var supplierId = $(this).data('id');
                $.ajax({
                    url: '{{ route('Proveedores.show', '') }}/' +
                        supplierId, // Cambia la ruta de acuerdo a tu ruta en Laravel
                    type: "GET",
                    success: function(response) {
                        $('#editsupplier_id').val(response.id);
                        $('#editruc').val(response.ruc);
                        $('#editrazon_social').val(response.razon_social);
                        $('#editdireccion').val(response.direccion);
                        $('#editdepartamento').val(response.departamento);
                        $('#editprovincia').val(response.provincia);
                        $('#editdistrito').val(response.distrito);
                        $('#editestado').val(response.estado);
                        $('#editcondicion').val(response.condicion);
                        $('#editProductModal').modal('show'); // Abre el modal
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });

            // Enviar el formulario de edición
            $('#editSupplierForm').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var supplierId = $('#editsupplier_id').val();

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
                    url: '{{ route('Proveedores.update', '') }}/' +
                        supplierId, // Asegúrate de que la ruta sea correcta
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
                            location
                                .reload(); // Recarga la página después de la actualización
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

            const workbook = XLSX.utils.table_to_book(visibleTable, {
                sheet: "Proveedores"
            });
            const fileName = `proveedores_${new Date().toISOString().slice(0,10)}.xlsx`;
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
            const url = new URL('{{ route('suppliers.excel') }}', window.location.origin);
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
            const url = new URL('{{ route('suppliers.pdf') }}', window.location.origin);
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
                link.download = `tabla_proveedores_${new Date().toISOString().slice(0,10)}.png`;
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
