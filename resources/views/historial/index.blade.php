@extends('include.template')
@php
    $rol = Auth::user()->rol ?? null;
@endphp
@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-info text-white me-2">
                <i class="mdi mdi-cube"></i>
            </span> Historial
        </h3>
    </div>

    <div class="row">
        <div class="card shadow" bis_skin_checked="1">
            <div class="card-body" bis_skin_checked="1">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Lista de Procesos</h4>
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
                
                {{-- Botones de acción múltiple --}}
                @if ($rol && tienePermiso($rol, 'Historial', 'eliminar'))
                    <div class="mb-3">
                        <button type="button" id="deleteMultiple" class="btn btn-danger" disabled>
                            <i class="mdi mdi-delete-forever"></i> Eliminar Seleccionados
                        </button>
                        <span id="selectedCount" class="ms-2 text-muted">0 elementos seleccionados</span>
                    </div>
                @endif

                <div class="row" bis_skin_checked="1">
                    <div class="col-12" bis_skin_checked="1">
                        <div id="order-listing_wrapper" class="dataTables_wrapper dt-bootstrap4 no-footer" bis_skin_checked="1">
                            <div class="row" bis_skin_checked="1">
                                <div class="col-sm-12" bis_skin_checked="1">
                                    <div class="table-responsive">
                                        <table id="order-listing" class="table dataTable no-footer" aria-describedby="order-listing_info">
                                            <thead>
                                                <tr>
                                                    @if ($rol && tienePermiso($rol, 'Historial', 'eliminar'))
                                                        <th class="d-flex" style="background:#f5f5f5;">
                                                            <div class="">
                                                                <input type="checkbox" class="form-check-input" id="selectAll" style="border: 1px solid black;">
                                                                <label class="form-check-label" for="selectAll">Todo</label>
                                                            </div>
                                                        </th>
                                                    @endif
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        style="width: 80px;background:#f5f5f5;">Código</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        style="width: 200px;background:#f5f5f5;">Descripción</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        style="width: 120px;background:#f5f5f5;">Módulo</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        style="width: 120px;background:#f5f5f5;">Código del módulo</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        style="width: 100px;background:#f5f5f5;">Usuario</th>
                                                    <th class="sorting" tabindex="0" aria-controls="order-listing"
                                                        style="width: 100px;background:#f5f5f5;">Fecha</th>
                                                    @if ($rol && tienePermiso($rol, 'Historial', 'eliminar'))
                                                        <th style="width: 100px;background:#f5f5f5;">Acciones</th>
                                                    @endif
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($processes as $process)
                                                    <tr class="odd">
                                                        @if ($rol && tienePermiso($rol, 'Historial', 'eliminar'))
                                                            <td class="d-flex justify-content-center align-items-center">
                                                                {{-- Checkbox para selección múltiple --}}
                                                                <div class="form-check">
                                                                    <input type="checkbox" class="form-check-input process-checkbox" 
                                                                           value="{{ $process->id }}" id="check_{{ $process->id }}" style="border: 1px solid black;">
                                                                    <label class="form-check-label" for="check_{{ $process->id }}"></label>
                                                                </div>
                                                            </td>
                                                        @endif
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $process->description }}</td>
                                                        <td>{{ $process->modulo }}</td>
                                                        <td>{{ $process->codigo_modulo }}</td>
                                                        <td>{{ $process->user }}</td>
                                                        <td>{{ $process->created_at ? $process->created_at->format('d/m/Y H:i') : '-' }}</td>
                                                        @if ($rol && tienePermiso($rol, 'Historial', 'eliminar'))
                                                            <td>
                                                                <form action="{{ route('Processes.destroy', $process->id) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button" class="btn btn-danger btn-sm deleteHistorial" title="Eliminar">
                                                                        <i class="mdi mdi-delete"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        @endif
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
@endsection

@section('script')
    {{-- Script para manejar checkboxes y eliminación múltiple --}}
    <script>
        $(document).ready(function() {
            // Verificar si DataTable ya está inicializado y destruirlo
            if ($.fn.DataTable.isDataTable('#order-listing')) {
                $('#order-listing').DataTable().destroy();
            }

            // Inicializar DataTable con configuración personalizada
            const table = $('#order-listing').DataTable({
                "language": {
                    "search": "Buscar:",
                    "lengthMenu": "Mostrar _MENU_ registros por página",
                    "zeroRecords": "No se encontraron resultados",
                    "info": "Mostrando página _PAGE_ de _PAGES_",
                    "infoEmpty": "No hay registros disponibles",
                    "infoFiltered": "(filtrado de _MAX_ registros totales)",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                "pageLength": 10,
                "lengthChange": true,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "columnDefs": [
                    @if ($rol && tienePermiso($rol, 'Historial', 'eliminar'))
                    {
                        "targets": [0, -1], // Primera columna (checkbox) y última (acciones)
                        "orderable": false
                    }
                    @else
                    {
                        "targets": [],
                        "orderable": true
                    }
                    @endif
                ]
            });

            // Evento cuando DataTable redibuja - reactivar eventos de checkboxes
            table.on('draw', function() {
                updateSelectAllCheckbox();
                updateDeleteButton();
                updateSelectedCount();
            });

            // Manejar checkbox "Seleccionar todo"
            $('#selectAll').change(function() {
                const isChecked = $(this).prop('checked');
                // Solo afectar checkboxes visibles en la página actual
                $('.process-checkbox:visible').prop('checked', isChecked);
                updateDeleteButton();
                updateSelectedCount();
            });

            // Manejar checkboxes individuales
            $(document).on('change', '.process-checkbox', function() {
                updateSelectAllCheckbox();
                updateDeleteButton();
                updateSelectedCount();
            });

            // Actualizar estado del checkbox "Seleccionar todo"
            function updateSelectAllCheckbox() {
                const visibleCheckboxes = $('.process-checkbox:visible');
                const checkedVisibleCheckboxes = $('.process-checkbox:visible:checked');
                
                $('#selectAll').prop('indeterminate', checkedVisibleCheckboxes.length > 0 && checkedVisibleCheckboxes.length < visibleCheckboxes.length);
                $('#selectAll').prop('checked', checkedVisibleCheckboxes.length === visibleCheckboxes.length && visibleCheckboxes.length > 0);
            }

            // Actualizar estado del botón eliminar múltiple
            function updateDeleteButton() {
                const checkedCheckboxes = $('.process-checkbox:checked').length;
                $('#deleteMultiple').prop('disabled', checkedCheckboxes === 0);
            }

            // Actualizar contador de elementos seleccionados
            function updateSelectedCount() {
                const checkedCheckboxes = $('.process-checkbox:checked').length;
                $('#selectedCount').text(checkedCheckboxes + ' elementos seleccionados');
            }

            // Eliminar múltiples registros
            $('#deleteMultiple').click(function() {
                const selectedIds = [];
                $('.process-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Ningún elemento seleccionado',
                        text: 'Por favor, selecciona al menos un elemento para eliminar.',
                    });
                    return;
                }

                Swal.fire({
                    title: "¿Estás seguro?",
                    text: `Se eliminarán ${selectedIds.length} registro(s). Esta acción no se puede deshacer.`,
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
                            url: "{{ route('Processes.destroyMultiple') }}",
                            type: "POST",
                            data: {
                                ids: selectedIds,
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(response) {
                                Swal.fire({
                                    title: "Eliminados",
                                    text: response.message,
                                    icon: "success",
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    title: "Error",
                                    text: xhr.responseJSON.message || "No se pudieron eliminar los registros.",
                                    icon: "error"
                                });
                            }
                        });
                    }
                });
            });

            // Eliminar registro individual
            $('.deleteHistorial').click(function() {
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
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    title: "Error",
                                    text: xhr.responseJSON.message || "No se pudo eliminar el registro.",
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
            // Obtener la instancia de DataTable
            const dataTable = $('#order-listing').DataTable();
            
            // Crear tabla temporal con solo los datos filtrados y visibles
            const filteredData = dataTable.rows({ search: 'applied' }).data().toArray();
            
            // Preparar datos para Excel (excluyendo checkboxes y acciones)
            const excelData = [];
            
            // Headers (sin checkbox y acciones)
            const headers = ['Código', 'Descripción', 'Módulo', 'Código del Módulo', 'Usuario', 'Fecha'];
            excelData.push(headers);
            
            // Obtener filas filtradas
            dataTable.rows({ search: 'applied' }).every(function(rowIdx, tableLoop, rowLoop) {
                const rowData = this.data();
                const rowNode = this.node();
                
                // Extraer datos de las celdas (saltando checkbox y acciones)
                const cells = $(rowNode).find('td');
                const rowArray = [];
                
                @if ($rol && tienePermiso($rol, 'Historial', 'eliminar'))
                    // Si hay permisos, saltar primera (checkbox) y última (acciones) columna
                    for (let i = 1; i < cells.length - 1; i++) {
                        rowArray.push($(cells[i]).text().trim());
                    }
                @else
                    // Si no hay permisos, tomar todas las columnas
                    cells.each(function(index) {
                        rowArray.push($(this).text().trim());
                    });
                @endif
                
                excelData.push(rowArray);
            });
            
            // Crear workbook y exportar
            const ws = XLSX.utils.aoa_to_sheet(excelData);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Historial");
            
            const fileName = `historial_procesos_${new Date().toISOString().slice(0,10)}.xlsx`;
            XLSX.writeFile(wb, fileName);
            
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

            // Obtener filtros actuales de DataTables
            const table = $('#order-listing').DataTable();
            const searchValue = table.search();
            const url = new URL('{{ route("processes.excel") }}', window.location.origin);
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

            // Obtener filtros actuales de DataTables
            const table = $('#order-listing').DataTable();
            const searchValue = table.search();
            const url = new URL('{{ route("processes.pdf") }}', window.location.origin);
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
                link.download = `historial_procesos_${new Date().toISOString().slice(0,10)}.png`;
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
