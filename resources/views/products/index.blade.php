@extends('include.template')
@php
    $rol = Auth::user()->rol ?? null;
@endphp
@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-info text-white me-2">
                <i class="mdi mdi-cube"></i>
            </span> Productos
        </h3>
        <nav aria-label="breadcrumb" class="d-flex align-items-center gap-2">
            @if ($rol && tienePermiso($rol, 'Productos', 'registrar'))
                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                    data-bs-target="#exampleModal-2">Nuevo<i class="mdi mdi-play-circle ms-1"></i></button>
            @endif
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
        <div class="card shadow" bis_skin_checked="1">
            <div class="card-body" bis_skin_checked="1">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Lista de Productos</h4>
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
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Purchased On: activate to sort column ascending"
                                                        style="width: 184.828px;background:#f5f5f5;">Codigo</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Customer: activate to sort column ascending"
                                                        style="width: 138.5px;background:#f5f5f5;">Nombre</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Ship to: activate to sort column ascending"
                                                        style="width: 115.641px;background:#f5f5f5;">Descripcion</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Actions: activate to sort column ascending"
                                                        style="width: 126.938px;background:#f5f5f5;">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($products as $product)
                                                    <tr class="odd">
                                                        <td>{{ $product->code }}</td>
                                                        <td>{{ $product->name }}</td>
                                                        <td>{{ $product->description }}</td>

                                                        <td
                                                            style="display: flex;align-items: flex-start;gap:10px;padding-bottom:20px;">
                                                            @if ($rol && tienePermiso($rol, 'Productos', 'eliminar'))
                                                                <form
                                                                    action="{{ route('Productos.destroy', $product->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        class="btn btn-danger p-2 deleteProduct">Eliminar</button>
                                                                </form>
                                                            @endif
                                                            @if ($rol && tienePermiso($rol, 'Productos', 'editar'))
                                                                <button type="button"
                                                                    class="btn btn-info p-2 editProductButton"
                                                                    data-id="{{ $product->id }}">Editar</button>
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




    @include('products.create')
    @extends('products.edit')
    @extends('products.tutoriales')
    <!-- Modal corregido -->
@endsection

@section('script')
    {{-- crear codigo nuevo para producto cuandos e abra el modal --}}
    <script>
        $('#exampleModal-2').on('show.bs.modal', function() {
            $.ajax({
                url: "{{ route('consultar.codeproducto') }}",
                type: "GET",
                success: function(response) {
                    $('#code').val(response.code);
                }
            });
        });
    </script>
    {{-- registrar un producto --}}
    <script>
        $(document).ready(function() {
            $("#createProductForm").submit(function(e) {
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
                    url: "{{ route('Productos.store') }}",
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
    {{-- listar y editar un producto --}}
    <script>
        $(document).ready(function() {
            // Abrir el modal y cargar los datos del producto
            $('.editProductButton').click(function() {
                var productId = $(this).data('id');
                $.ajax({
                    url: '{{ route('Productos.show', '') }}/' + productId,
                    type: "GET",
                    success: function(response) {
                        $('#product_id').val(response.id);
                        $('#editCode').val(response.code);
                        $('#editName').val(response.name);
                        $('#editDescription').val(response.description);
                        $('#editProductModal').modal('show');
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });

            // Enviar el formulario de edición
            $('#editProductForm').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var productId = $('#product_id').val();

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
                    url: '{{ route('Productos.update', '') }}/' +
                        productId, // Asegúrate que coincide con tu ruta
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
    {{-- eliminar un producto --}}
    <script>
        $(document).ready(function() {
            $('.deleteProduct').click(function() {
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
                                        "No se pudo eliminar el producto.",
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
            
            const workbook = XLSX.utils.table_to_book(visibleTable, {sheet: "Productos"});
            const fileName = `productos_${new Date().toISOString().slice(0,10)}.xlsx`;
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
            const url = new URL('{{ route("products.excel") }}', window.location.origin);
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
            const url = new URL('{{ route("products.pdf") }}', window.location.origin);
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
                link.download = `tabla_productos_${new Date().toISOString().slice(0,10)}.png`;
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
