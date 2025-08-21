@extends('include.template')

@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-info text-white me-2">
                <i class="mdi mdi-package-variant"></i>
            </span> Historial Stock
        </h3>
      
    </div>
    <div class="row">
        <div class="card shadow" bis_skin_checked="1">
            <div class="card-body" bis_skin_checked="1">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Lista de Productos - Stock</h4>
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
                                                        style="width: 138.5px;background:#f5f5f5;">Producto</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Ship to: activate to sort column ascending"
                                                        style="width: 115.641px;background:#f5f5f5;">Stock</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Base Price: activate to sort column ascending"
                                                        style="width: 145.609px;background:#f5f5f5;">Historial</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Base Price: activate to sort column ascending"
                                                        style="width: 145.609px;background:#f5f5f5;">Editar</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($stocks as $stock)
                                                    @if ($stock->stock > 0 && $stock->product)
                                                        <tr class="odd">
                                                            <td>{{ $stock->product->code }}</td>
                                                            <td>{{ $stock->product->name }}</td>
                                                            <td>{{ $stock->stock }}</td>
                                                            <td
                                                                style="display: flex;align-items: flex-start;gap:10px;padding-bottom:20px;">
                                                                <button type="button"
                                                                    class="btn btn-info p-2 historalStock"
                                                                    data-id="{{ $stock->product->id }}"
                                                                    data-product="{{ $stock->product->name }}">
                                                                    <i class="mdi mdi-eye"></i>
                                                                </button>
                                                            </td>
                                                            <td>
                                                                <button type="button"
                                                                    class="btn btn-info p-2 editStockButton"
                                                                    data-id="{{ $stock->id }}">
                                                                    Editar
                                                                </button>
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


    @include('stock.historial')
    @extends('stock.edit')
@endsection

@section('script')
    <!-- Scripts necesarios para exportar -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

    {{-- consultar show y editar --}}
    <script>
        $(document).ready(function() {
            $('.editStockButton').click(function() {
                var stockId = $(this).data('id');
                $(".error-message").text("");
                $.ajax({
                    url: '{{ url('stock') }}/' + stockId + '/edit',
                    type: "GET",
                    success: function(response) {
                        $('#editstock_id').val(response.id);
                        $('#editstock').val(response.stock);
                        // Bootstrap 5: abrir modal correctamente
                        if (typeof bootstrap !== 'undefined') {
                            var modal = new bootstrap.Modal(document.getElementById(
                                'modalEditStock'));
                            modal.show();
                        } else {
                            // Bootstrap 4 fallback
                            $('#modalEditStock').modal('show');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se pudo cargar la información del stock.'
                        });
                    }
                });
            });

            $('#editStockForm').submit(function(e) {
                e.preventDefault();
                var formData = new FormData(this);
                var stockId = $('#editstock_id').val();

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
                    url: '{{ route('Stock.update', '') }}/' + stockId,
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

            // Remover la columna de historial (última columna)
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
                sheet: "Stock"
            });
            const fileName = `stock_${new Date().toISOString().slice(0,10)}.xlsx`;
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
            const url = new URL('{{ route('stock.excel') }}', window.location.origin);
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
            const url = new URL('{{ route('stock.pdf') }}', window.location.origin);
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
                link.download = `tabla_stock_${new Date().toISOString().slice(0,10)}.png`;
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

        // Variables globales para el historial
        let currentProductId = null;
        let currentProductName = '';

        // Exportar historial a Excel
        function exportHistorialToExcel() {
            const table = document.getElementById('order-listing-2');

            // Crear una copia de la tabla solo con las filas visibles
            const visibleTable = table.cloneNode(true);
            const tbody = visibleTable.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));

            // Remover filas ocultas
            rows.forEach(row => {
                if (row.style.display === 'none') {
                    row.remove();
                }
            });

            const workbook = XLSX.utils.table_to_book(visibleTable, {
                sheet: "Historial Stock"
            });
            const fileName =
                `historial_stock_${currentProductName.replace(/[^a-zA-Z0-9]/g, '_')}_${new Date().toISOString().slice(0,10)}.xlsx`;
            XLSX.writeFile(workbook, fileName);

            Swal.fire({
                icon: 'success',
                title: 'Excel generado',
                text: 'El archivo Excel se ha descargado correctamente',
                timer: 2000,
                showConfirmButton: false
            });
        }

        // Exportar historial a CSV
        function exportHistorialToCSV() {
            if (!currentProductId) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No hay producto seleccionado'
                });
                return;
            }

            Swal.fire({
                title: 'Generando CSV...',
                text: 'Por favor, espera.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const url = new URL('{{ route('stock.historial.excel') }}', window.location.origin);
            url.searchParams.append('product_id', currentProductId);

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

        // Exportar historial a PDF
        function exportHistorialToPDF() {
            if (!currentProductId) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No hay producto seleccionado'
                });
                return;
            }

            Swal.fire({
                title: 'Generando PDF...',
                text: 'Por favor, espera.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const url = new URL('{{ route('stock.historial.pdf') }}', window.location.origin);
            url.searchParams.append('product_id', currentProductId);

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

        // Capturar historial como imagen
        function captureHistorialTable() {
            const tableContainer = document.querySelector('#exampleModal-2 .table-responsive');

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
                link.download =
                    `historial_stock_${currentProductName.replace(/[^a-zA-Z0-9]/g, '_')}_${new Date().toISOString().slice(0,10)}.png`;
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

    <script>
        $(document).ready(function() {
            // Abrir el modal y cargar los datos del producto
            $('.historalStock').click(function() {
                var productId = $(this).data('id');
                var productoname = $(this).data('product');

                // Almacenar información del producto actual para exportaciones
                currentProductId = productId;
                currentProductName = productoname;

                // Destruir DataTable si ya está inicializado
                if ($.fn.DataTable.isDataTable('#order-listing-2')) {
                    $('#order-listing-2').DataTable().destroy();
                }

                // Limpiar el tbody de la tabla
                $('#order-listing-2 tbody').empty();

                $.ajax({
                    url: '{{ url('stock') }}/' + productId,
                    type: 'GET',
                    success: function(response) {
                        // Agregar nuevas filas
                        $.each(response, function(index, item) {
                            var tdBg = '';
                            if (item.origen === 'controls') {
                                tdBg =
                                    'style="background-color: #f9c5cf; color: #856404;"'; // amarillo claro, texto oscuro
                            } else if (item.origen === 'receipts') {
                                tdBg =
                                    'style="background-color: #d1ecf1; color: #0c5460;"'; // azul claro, texto oscuro
                            }

                            // Icono según el origen
                            var icono = '';
                            if (item.origen === 'controls') {
                                icono =
                                    '<i class="mdi mdi-arrow-down-bold" style="color:#856404;"></i>';
                            } else {
                                icono =
                                    '<i class="mdi mdi-arrow-up-bold" style="color:#0c5460;"></i>';
                            }

                            var row = '<tr class="odd">' +
                                '<td class="sorting_1" ' + tdBg + '>' + (index + 1) +
                                '</td>' +
                                '<td ' + tdBg + '>' + (item.fecha ?? 'N/A') + '</td>' +
                                '<td ' + tdBg + '>' + (item.cantidad ?? 'N/A') +
                                '</td>' +
                                '<td ' + tdBg + '>' + (item.stock ?? 'N/A') + '</td>' +
                                '<td ' + tdBg + '>' + icono + '</td>' +
                                '</tr>';
                            $('#order-listing-2 tbody').append(row);
                        });

                        $('.product-name').text('Producto - ' + productoname);

                        $('#exampleModal-2').modal('show');

                        // Inicializar DataTable después de mostrar el modal y agregar los datos
                        $('#order-listing-2').DataTable();
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>

    {{-- crear otra tabla con su buscar --}}
    {{-- <script>
        $(document).ready(function() {
            $('#order-listing-3').DataTable();

        });
    </script> --}}
@endsection
