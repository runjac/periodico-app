@extends('include.template')
@php
    $rol = Auth::user()->rol ?? null;
@endphp
@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-info text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Otros Gastos
        </h3>
        <nav aria-label="breadcrumb" class="d-flex align-items-center gap-2">
            @if ($rol && tienePermiso($rol, 'Egresos Otros', 'registrar'))
                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                    data-bs-target="#exampleModal-2">Registro<i class="mdi mdi-play-circle ms-1"></i></button>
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
        <div class="card" bis_skin_checked="1">
            <div class="card-body" bis_skin_checked="1" style="padding: 20px 5px 20px 5px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Lista de otros gastos</h4>
                      @if ($rol && tienePermiso($rol, 'Egresos Otros', 'reporte'))                                                                                                          
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-success btn-sm" onclick="exportToExcel()">
                                    <i class="mdi mdi-file-excel"></i> Excel
                                </button>
                                <button type="button" class="btn btn-info btn-sm" onclick="exportToCsv()">
                                    <i class="mdi mdi-file-delimited"></i> CSV
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" onclick="exportToPdf()">
                                    <i class="mdi mdi-file-pdf"></i> PDF
                                </button>
                                <button type="button" class="btn btn-warning btn-sm" onclick="captureScreen()">
                                    <i class="mdi mdi-camera"></i> Captura
                                </button>
                            </div>
                     @endif
                </div>

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 gap-3 flex-wrap">
                    <div class="d-flex align-items-center gap-2" style="max-width: 350px;">
                        <label for="datatable-length" class="me-2 mb-0" style="font-size: 0.8125rem;">Mostrar</label>
                        <select id="datatable-length" class="form-select py-1"
                            style="width: 90px; font-size: 0.8rem; padding:10px !important; border: 1px solid #b8b8b8;">
                            <option value="1">1</option>
                            <option value="10" selected>10</option>
                            <option value="20">20</option>
                            <option value="30">30</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                            <option value="all">Todos</option>
                        </select>
                        <span class="ms-2 me-2" style="font-size: 0.8125rem;">entradas</span>
                    </div>
                    <div class="d-flex align-items-center gap-2" style="max-width: 400px;">
                        <label class="mb-0" style="font-size: 0.8125rem;">Desde</label>
                        <input type="text" id="fecha-inicio" class="form-control py-1 flatpickr-input"
                            style="font-size: 0.8rem; border: 1px solid #b8b8b8; width: 130px; padding:14px !important;"
                            placeholder="Selecciona fecha">
                        <label class="mb-0 ms-2" style="font-size: 0.8125rem;">Hasta</label>
                        <input type="text" id="fecha-fin" class="form-control py-1 flatpickr-input"
                            style="font-size: 0.8rem; border: 1px solid #b8b8b8; width: 130px; padding:14px !important;"
                            placeholder="Selecciona fecha">
                    </div>
                    <div style="min-width:200px; width:100%; max-width:300px;">
                        <input type="search" id="search-input" class="form-control py-1"
                            style="font-size: 0.8rem; padding:14px !important; border: 1px solid #b8b8b8;"
                            placeholder="Buscar">
                    </div>
                </div>

                <div class="media" bis_skin_checked="1">
                    <div class="media-body w-100" bis_skin_checked="1">
                        <div class="">
                            <div class="p-3 ">
                                <div class="row">
                                    <div id="expenses-list">
                                        <div class="col-12 p-0">
                                            <div class="accordion accordion-bordered" id="accordion-2" role="tablist">
                                                @foreach ($expenses as $expense)
                                                    <div class="card border-0 shadow m-0 rounded-4 overflow-hidden mb-4">
                                                        <!-- Header -->
                                                        <div class="card-header bg-teal text-white m-0 p-4" role="tab"
                                                            id="heading-{{ $expense->id }}">
                                                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                                <div class="d-flex align-items-center">
                                                                    <i class="mdi mdi-file-document me-2 text-dark"></i>
                                                                    <h5 class="mb-0">
                                                                        <a data-bs-toggle="collapse"
                                                                            href="#collapse-{{ $expense->id }}"
                                                                            aria-expanded="false"
                                                                            aria-controls="collapse-{{ $expense->id }}"
                                                                            class="collapsed text-decoration-none text-dark">
                                                                            {{ $expense->receipts->receipt_type ?? '' }}
                                                                            #{{ $expense->receipts->number ?? '' }} 
                                                                            <span>{{ $expense->description ?? '' }}</span>
                                                                        </a>
                                                                    </h5>
                                                                </div>
                                                                <div class="d-flex gap-2">
                                                                    {{-- @if ($rol && tienePermiso($rol, 'Egresos Otros', 'reporte'))
                                                                        <button class="btn btn-sm btn-teal imprimir-btn"
                                                                            style="height: 35px;"
                                                                            data-target="contenedor-card-{{ $expense->id }}">
                                                                            <i class="mdi mdi-printer"></i>
                                                                        </button>
                                                                    @endif --}}
                                                                    @if ($rol && tienePermiso($rol, 'Egresos Otros', 'editar'))
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-info editProductOtherButton"
                                                                            data-id="{{ $expense->id }}" style="height: 35px;">
                                                                            <i class="mdi mdi-pencil"></i>
                                                                        </button>
                                                                    @endif
                                                                    @if ($rol && tienePermiso($rol, 'Egresos Otros', 'eliminar'))
                                                                        <form action="{{ route('PurchasedOther.destroy', $expense->id) }}"
                                                                            method="POST" class="d-inline" style="height: 35px;">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-danger deleteProductOtherButton">
                                                                                <i class="mdi mdi-delete"></i>
                                                                            </button>
                                                                        </form>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="d-flex flex-wrap gap-2 mt-3">
                                                                <span class="badge rounded-pill badge-teal fs-13">
                                                                    <i class="mdi mdi-calendar me-1"></i>
                                                                    {{ $expense->date ?? '' }}
                                                                </span>
                                                                <span class="badge rounded-pill badge-teal fs-13">
                                                                    <i class="mdi mdi-package-variant-closed me-1"></i>
                                                                    {{ $expense->receipts->purchasedOthers->count() ?? 0 }} productos
                                                                </span>
                                                                <span class="badge rounded-pill badge-teal fs-13">
                                                                    <i class="mdi mdi-tag me-1"></i>
                                                                    {{ $expense->receipts->suppliers->razon_social ?? 'Sin proveedor' }}
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <!-- Products -->
                                                        <div class="table-responsive" id="contenedor-card-{{ $expense->id }}">
                                                            <div style="min-width: 600px;">
                                                                <div id="collapse-{{ $expense->id }}" class="collapse"
                                                                    role="tabpanel"
                                                                    aria-labelledby="heading-{{ $expense->id }}"
                                                                    data-bs-parent="#accordion-2">
                                                                    <div class="card-body p-4">
                                                                        <div class="row fw-medium text-muted mb-3 px-1">
                                                                            <div class="col-6 text-dark">Producto</div>
                                                                            <div class="col-2 text-end text-dark">Cantidad</div>
                                                                            <div class="col-2 text-end text-dark">Precio unitario</div>
                                                                            <div class="col-2 text-end text-dark">Subtotal</div>
                                                                        </div>
                                                                        <hr class="mb-4" style="background-color: #e9ecef; opacity: 0.7;">
                                                                        
                                                                        <div class="mb-4">
                                                                            @if ($expense->receipts && $expense->receipts->purchasedOthers && $expense->receipts->purchasedOthers->count())
                                                                                @foreach ($expense->receipts->purchasedOthers as $purchasedOther)
                                                                                    <div class="row align-items-center mb-4">
                                                                                        <div class="col-6 mb-2 mb-md-0">
                                                                                            <div class="d-flex align-items-center">
                                                                                                <div class="rounded-circle p-2 me-3 bg-teal-light">
                                                                                                    <i class="mdi mdi-package-variant-closed text-teal"></i>
                                                                                                </div>
                                                                                                <div>
                                                                                                    <div class="fw-medium">
                                                                                                        {{ $purchasedOther->detail ?? '-' }}
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-2 text-end">
                                                                                            <span class="badge rounded-pill bg-teal-light text-teal">
                                                                                                {{ $purchasedOther->amount ?? '-' }}
                                                                                            </span>
                                                                                        </div>
                                                                                        <div class="col-2 text-end">
                                                                                            <span class="badge rounded-pill bg-teal-light text-teal">
                                                                                                {{ $purchasedOther->price_unit ?? '-' }}
                                                                                            </span>
                                                                                        </div>
                                                                                        <div class="col-2 text-end fw-medium">
                                                                                            {{ isset($purchasedOther->total_price) ? number_format($purchasedOther->total_price, 2) : '-' }}
                                                                                        </div>
                                                                                    </div>
                                                                                @endforeach
                                                                            @else
                                                                                <div class="text-center text-muted mb-4">Sin productos</div>
                                                                            @endif
                                                                        </div>

                                                                        <!-- Información Adicional -->
                                                                        <div class="mt-4 pt-3 border-top">
                                                                            <div class="card border-0 rounded-3" style="background-color: #f8f9fa;">
                                                                                <div class="card-body p-3">
                                                                                    <h6 class="mb-3 text-muted text-dark">Información Adicional</h6>
                                                                                    <div class="row g-3">
                                                                                        <div class="col-md-6">
                                                                                            <div class="d-flex justify-content-between mb-2">
                                                                                                <span class="text-muted text-dark">Método de pago:</span>
                                                                                                <span class="fw-medium">{{ $expense->receipts->payment_type ?? '-' }}</span>
                                                                                            </div>
                                                                                            <div class="d-flex justify-content-between mb-2">
                                                                                                <span class="text-muted text-dark">Fecha de emisión:</span>
                                                                                                <span class="fw-medium">{{ $expense->date ?? '-' }}</span>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="d-flex justify-content-between mb-2">
                                                                                                <span class="text-muted text-dark">Tipo:</span>
                                                                                                <span class="fw-medium">{{ $expense->expense_type ?? '-' }}</span>
                                                                                            </div>
                                                                                            <div class="d-flex justify-content-between mb-2">
                                                                                                <span class="text-muted text-dark">Descripción:</span>
                                                                                                <span class="fw-medium" style="text-align: end;">{{ $expense->description ?? '-' }}</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Footer -->
                                                                    <div class="card-footer p-4" style="background-color: #f8f9fa;">
                                                                        <div class="row">
                                                                            <div class="col-md-6 mb-3 mb-md-0">
                                                                                <div class="small text-muted mb-1 text-dark">
                                                                                    Recibo Registrada el {{ $expense->date ?? '-' }}
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div class="d-flex flex-column align-items-md-end">
                                                                                    <div class="d-flex justify-content-between text-muted w-100 w-md-75 mb-1 text-dark">
                                                                                        <span>Subtotal:</span>
                                                                                        <span>{{ number_format($expense->receipts->subtotal ?? 0, 2) }}</span>
                                                                                    </div>
                                                                                    <div class="d-flex justify-content-between text-muted w-100 w-md-75 mb-1 text-dark">
                                                                                        <span>Impuestos:</span>
                                                                                        <span>{{ number_format($expense->receipts->igv ?? 0, 2) }}</span>
                                                                                    </div>
                                                                                    <div class="d-flex justify-content-between w-100 w-md-75 mt-2 pt-2 border-top">
                                                                                        <span class="fw-bold">Total:</span>
                                                                                        <span class="fw-bold fs-5 text-teal">S/ {{ number_format($expense->receipts->total ?? 0, 2) }}</span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card-body" id="pagination-container">
                                        {{ $expenses->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('PurchasedOther.create')
    @include('PurchasedOther.edit')
    @include('PurchasedOther.tutoriales')
@endsection

@section('script')
    <!-- Variables globales para permisos -->
    <script>
        window.canEdit = @json($rol && tienePermiso($rol, 'Egresos Otros', 'editar'));
        window.canDelete = @json($rol && tienePermiso($rol, 'Egresos Otros', 'eliminar'));
        window.canShow = @json($rol && tienePermiso($rol, 'Egresos Otros', 'mostrar'));
        window.canRegister = @json($rol && tienePermiso($rol, 'Egresos Otros', 'registrar'));
        window.canReport = @json($rol && tienePermiso($rol, 'Egresos Otros', 'reporte'));
    </script>

    <!--funcione los select busqueda y bloquear input number-->
    <script>
        $(document).ready(function() {
            $('#exampleModal-2').on('shown.bs.modal', function() {
                $('.js-example-basic-single').select2({
                    dropdownParent: $('#exampleModal-2')
                });

                $('#receipt_type_select').on('change', function() {
                    const selectedValue = $(this).val();
                    const input = $('#receipt_number_input');

                    if (selectedValue === 'Sin recibo') {
                        input.prop('disabled', true).val('');
                    } else {
                        input.prop('disabled', false);
                    }
                });
            });

            $('#editProductOtherModal').on('shown.bs.modal', function() {
                $('.js-example-basic-single').select2({
                    dropdownParent: $('#editProductOtherModal')
                });

                $('#edit_receipt_type').on('change', function() {
                    const selectedValue = $(this).val();
                    const input = $('#edit_number');

                    if (selectedValue === 'Sin recibo') {
                        input.prop('disabled', true).val('');
                    } else {
                        input.prop('disabled', false);
                    }
                });
            });
        });
    </script>

    <!--Crear nuevo formulario de productos, eliminar filas, bloquer select selecionados-->
    <script>
        $(document).ready(function() {
            // Usar delegación de eventos para elementos que pueden no existir al cargar la página
            $(document).on('click', '#btn-agregar-producto', function(e) {
                e.preventDefault();

                const fila = document.createElement('div');
                fila.className = 'row fila-producto mt-2';

                fila.innerHTML = `
                    <div class="col-12 col-lg-5">
                        <div class="form-group">
                            <label>Detalle</label>
                            <input type="text" class="form-control" name="detail[]" placeholder="detalle">
                        </div>
                    </div>
                    <div class="col-6 col-lg-2">
                        <div class="form-group">
                            <label>Cantidad</label>
                            <input type="number" class="form-control stock-input" name="amount[]" placeholder="cantidad">
                        </div>
                    </div>
                    <div class="col-6 col-lg-2">
                        <div class="form-group">
                            <label>Precio unitario</label>
                            <input type="number" class="form-control" name="price_unit[]" placeholder="precio unitario" step="0.01">
                        </div>
                    </div>
                    <div class="col-6 col-lg-2">
                        <div class="form-group">
                            <label>Precio total</label>
                            <input type="number" class="form-control" name="total_price[]" placeholder="precio total" step="0.01">
                        </div>
                    </div>
                    <div class="col-12 col-lg-1 d-flex mb-2 flex-column">
                        <label style="padding-bottom: 2px;">Eliminar</label>
                        <button type="button" class="btn btn-danger btn-eliminar w-100 d-flex justify-content-center">
                            <i class="mdi mdi-delete-forever"></i>
                        </button>
                    </div>
                `;

                const container = document.getElementById('productos-container');
                if (container) {
                    container.appendChild(fila);
                }
            });

            // Delegación de eventos para input en productos-container
            $(document).on('input', '#productos-container input', function(e) {
                const fila = e.target.closest('.fila-producto');
                if (!fila) return;
                
                const cantidadInput = fila.querySelector('input[name="amount[]"]');
                const unitPriceInput = fila.querySelector('input[name="price_unit[]"]');
                const totalPriceInput = fila.querySelector('input[name="total_price[]"]');
                
                if (cantidadInput && unitPriceInput && totalPriceInput) {
                    const cantidad = parseFloat(cantidadInput.value) || 0;
                    const unitPrice = parseFloat(unitPriceInput.value) || 0;
                    totalPriceInput.value = (cantidad * unitPrice).toFixed(2);
                    
                    // Recalcular totales cuando cambia el precio total
                    recalcularTotalesCreate();
                }
            });

            // Eliminar fila con delegación de eventos
            $(document).on('click', '.btn-eliminar', function(e) {
                e.preventDefault();
                const fila = e.target.closest('.fila-producto');
                if (fila) {
                    fila.remove();
                }
            });
        });
    </script>

    <!--Crear nuevo formulario de productos, eliminar filas para el editar-->
    <script>
        $(document).ready(function() {
            // Agregar nueva fila de gasto en edición
            $(document).on('click', '#btn-edit-agregar-gasto', function(e) {
                e.preventDefault();

                const fila = document.createElement('div');
                fila.className = 'row fila_producto_edit mt-2';

                fila.innerHTML = `
                    <div class="col-12 col-lg-5">
                        <div class="form-group">
                            <label>Detalle</label>
                            <input type="text" class="form-control" name="detail[]" placeholder="detalle">
                        </div>
                    </div>
                    <div class="col-6 col-lg-2">
                        <div class="form-group">
                            <label>Cantidad</label>
                            <input type="number" class="form-control stock-input" name="amount[]" placeholder="cantidad">
                        </div>
                    </div>
                    <div class="col-6 col-lg-2">
                        <div class="form-group">
                            <label>Precio unitario</label>
                            <input type="number" class="form-control" name="price_unit[]" placeholder="precio unitario" step="0.01">
                        </div>
                    </div>
                    <div class="col-6 col-lg-2">
                        <div class="form-group">
                            <label>Precio total</label>
                            <input type="number" class="form-control" name="total_price[]" placeholder="precio total" step="0.01">
                        </div>
                    </div>
                    <div class="col-12 col-lg-1 d-flex mb-2 flex-column">
                        <label style="padding-bottom: 2px;">Eliminar</label>
                        <button type="button" class="btn btn-danger btn_eliminar_editar w-100 d-flex justify-content-center">
                            <i class="mdi mdi-delete-forever"></i>
                        </button>
                    </div>
                `;

                const container = document.getElementById('edit_productos_container');
                if (container) {
                    container.appendChild(fila);
                }
            });

            $(document).on('input', '#edit_productos_container input', function(e) {
                const fila = e.target.closest('.fila_producto_edit');
                if (!fila) return;
                
                const cantidadInput = fila.querySelector('input[name="amount[]"]');
                const unitPriceInput = fila.querySelector('input[name="price_unit[]"]');
                const totalPriceInput = fila.querySelector('input[name="total_price[]"]');
                
                if (cantidadInput && unitPriceInput && totalPriceInput) {
                    const cantidad = parseFloat(cantidadInput.value) || 0;
                    const unitPrice = parseFloat(unitPriceInput.value) || 0;
                    totalPriceInput.value = (cantidad * unitPrice).toFixed(2);
                    
                    // Recalcular totales cuando cambia el precio total
                    recalcularTotalesEdit();
                }
            });

            // Eliminar fila en edición
            $(document).on('click', '.btn_eliminar_editar', function(e) {
                e.preventDefault();
                const fila = e.target.closest('.fila_producto_edit');
                if (fila) {
                    fila.remove();
                }
            });
        });
    </script>

    <!--sacar el total, igv y subtotal-->
    <script>
        //cuando presionas en el checkbox - create
        $(document).on('change', '#igv-checkbox-create', function() {
            recalcularTotalesCreate();
        });

        //sacar el total y el igv - create
        $(document).on('input', '#productos-container input[name="total_price[]"]', function() {
            recalcularTotalesCreate();
        });

        //cuando presionas en el checkbox - edit
        $(document).on('change', '#edit-igv-checkbox', function() {
            recalcularTotalesEdit();
        });

        //sacar el total y el igv - edit
        $(document).on('input', '#edit_productos_container input[name="total_price[]"]', function() {
            recalcularTotalesEdit();
        });

        $(document).on('input', 'input[name="amount[]"], input[name="price_unit[]"]', function() {
            let subtotal = 0;
            $('.fila-producto').each(function() {
                const cantidad = parseFloat($(this).find('input[name="amount[]"]').val()) || 0;
                const unitPrice = parseFloat($(this).find('input[name="price_unit[]"]').val()) || 0;
                const total = cantidad * unitPrice;
                $(this).find('input[name="total_price[]"]').val(total.toFixed(2));
                subtotal += total;
            });

            // Calcular IGV para create
            let igv = 0;
            if ($('.form-check-input-create').is(':checked')) {
                subtotal = subtotal / 1.18;
                igv = subtotal * 0.18;
            }
            
            $('input[name="subtotales"]').val(subtotal.toFixed(2));
            $('input[name="igvs"]').val(igv.toFixed(2));
            $('#totales').val((subtotal + igv).toFixed(2));

            let $totales = 0;
            $('.fila_producto_edit').each(function() {
                const cantidad = parseFloat($(this).find('input[name="amount[]"]').val()) || 0;
                const unitPrice = parseFloat($(this).find('input[name="price_unit[]"]').val()) || 0;
                const total = cantidad * unitPrice;
                $(this).find('input[name="total_price[]"]').val(total.toFixed(2));
                $totales += total;
            });

            // Calcular IGV para edit
            let editIgv = 0;
            let editSubtotal = $totales;
            if ($('.form-check-input').is(':checked')) {
                editSubtotal = $totales / 1.18;
                editIgv = editSubtotal * 0.18;
            }
            
            $('input[name="subtotal"]').val(editSubtotal.toFixed(2));
            $('input[name="igv"]').val(editIgv.toFixed(2));
            $('#edit_total').val((editSubtotal + editIgv).toFixed(2));
        });

        // Funciones auxiliares para cálculos IGV
        function recalcularTotalesCreate() {
            let totalPrice = 0;

            // Sumar todos los precios totales
            $('#productos-container input[name="total_price[]"]').each(function() {
                const valor = parseFloat($(this).val()) || 0;
                totalPrice += valor;
            });

            let subtotal = 0;
            let igv = 0;

            if ($('#igv-checkbox-create').is(':checked')) {
                // Si está activado: calcular precio sin IGV
                subtotal = totalPrice / 1.18; // Precio sin IGV
                igv = subtotal * 0.18;       // IGV del 18%
            } else {
                // Si está desactivado: suma directa
                subtotal = totalPrice;
                igv = 0;
            }

            $('#subtotales').val(subtotal.toFixed(2));
            $('#igvs').val(igv.toFixed(2));
            $('#totales').val((subtotal + igv).toFixed(2));
        }

        // Función para recalcular totales en EDIT
        function recalcularTotalesEdit() {
            let totalPrice = 0;

            // Sumar todos los precios totales
            $('#edit_productos_container input[name="total_price[]"]').each(function() {
                const valor = parseFloat($(this).val()) || 0;
                totalPrice += valor;
            });

            let subtotal = 0;
            let igv = 0;

            if ($('#edit-igv-checkbox').is(':checked')) {
                // Si está activado: calcular precio sin IGV
                subtotal = totalPrice / 1.18; // Precio sin IGV
                igv = subtotal * 0.18;       // IGV del 18%
            } else {
                // Si está desactivado: suma directa
                subtotal = totalPrice;
                igv = 0;
            }

            $('#edit_subtotal').val(subtotal.toFixed(2));
            $('#edit_igv').val(igv.toFixed(2));
            $('#edit_total').val((subtotal + igv).toFixed(2));
        }
    </script>

    <!--Registrar-->
    <script>
        $(document).ready(function() {
            $("#createProductForm").submit(function(e) {
                e.preventDefault();
                $(".error-message").text("");

                const receiptType = $("#receipt_type_select").val();
                
                // Verificar proveedor usando el nuevo sistema de consulta
                const supplierId = $("#supplier_id").val();
                const supplierRucHidden = $("#supplier_ruc_hidden").val();
                const supplierRuc = $("#supplier_ruc").val();

                // Validar que haya un proveedor seleccionado o RUC para crear automáticamente
                if ((receiptType === "Factura" || receiptType === "Boleta") && 
                    (!supplierId && !supplierRucHidden && !supplierRuc)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Proveedor requerido',
                        text: 'Por favor, consulte un proveedor válido usando el botón "Consultar".',
                    });
                    return;
                }
                if ((receiptType === "")) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tipo de recibo requerido',
                        text: 'Por favor, seleccione un tipo de recibo.',
                    });
                    return;
                }

                const formData = new FormData(this);
                formData.append("date", $("#date").val());
                formData.append("receipt_type", $("#receipt_type_select").val());
                formData.append("number", $("#receipt_number_input").val());
                formData.append("description", $("#description").val());
                formData.append("payment_type", $("#payment_type").val());
                
                // Usar los nuevos campos de proveedor
                formData.append("id_supplier", $("#supplier_id").val());
                formData.append("supplier_ruc", $("#supplier_ruc_hidden").val() || $("#supplier_ruc").val());
                
                formData.append("subtotal", $("#subtotales").val());
                formData.append("igv", $("#igvs").val());
                formData.append("total", $("#totales").val());

                $(".fila-producto").each(function(index) {
                    let detail = $(this).find('input[name="detail[]"]').val();
                    let amount = $(this).find('input[name="amount[]"]').val();
                    let price_unit = $(this).find('input[name="price_unit[]"]').val();
                    let total_price = $(this).find('input[name="total_price[]"]').val();

                    formData.append(`productos[${index}][detail]`, detail);
                    formData.append(`productos[${index}][amount]`, amount);
                    formData.append(`productos[${index}][price_unit]`, price_unit);
                    formData.append(`productos[${index}][total_price]`, total_price);
                });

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
                    url: "{{ route('PurchasedOther.store') }}",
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
                        let errorMessage = "";

                        $.each(errors, function(key, value) {
                            errorMessage += value[0] + '<br>';
                            $(`[data-error="${key}"]`).text(value[0]);
                        });

                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            html: errorMessage,
                            timer: 5000,
                            showConfirmButton: true
                        });
                    }
                });
            });
        });
    </script>

    <!-- datos que llegan - CORREGIDO: Cambio de nombre de variable -->
    <script>
        const expensesList = @json($expenses);
        console.log(expensesList);
    </script>

    <!--show-->
    <script>
        $(document).on('click', '.editProductOtherButton', function() {
            var expenseId = $(this).data('id');
            $(".error-message").text("");

            $.ajax({
                url: '{{ route('PurchasedOther.show', '') }}/' + expenseId,
                type: "GET",
                success: function(response) {
                    console.log(response);
                    $('#expense_id').val(response.id);
                    $('#edit_receipt_type').val(response.receipts.receipt_type);
                    $('#edit_number').val(response.receipts.number);
                    let fecha = response.date.trim();
                    $('#edit_date').val(fecha);
                    $('#edit_description').val(response.description);
                    $('#edit_payment_type').val(response.receipts.payment_type);
                    
                    // Configurar los campos de proveedor del nuevo sistema
                    $('#edit_supplier_id').val(response.receipts.id_supplier);
                    if (response.receipts.suppliers) {
                        // Cargar RUC/DNI en el campo de entrada
                        $('#edit_supplier_ruc').val(response.receipts.suppliers.ruc);
                        
                        // Mostrar razón social en el campo de información con estilo de encontrado
                        $('#edit_supplier_name_display').val(`✓ ${response.receipts.suppliers.razon_social}`).css({
                            'background-color': '#d4edda',
                            'color': '#155724',
                            'border-color': '#c3e6cb'
                        });
                    } else {
                        // Limpiar campos si no hay proveedor
                        $('#edit_supplier_ruc').val('');
                        $('#edit_supplier_name_display').val('').css({
                            'background-color': '#f8f9fa',
                            'color': '#6c757d'
                        });
                    }
                    
                    $('#edit_subtotal').val(response.receipts.subtotal || 0);
                    $('#edit_igv').val(response.receipts.igv || 0);
                    $('#edit_total').val(response.receipts.total);

                    // Configurar el checkbox de IGV basado en si hay IGV
                    if (response.receipts.igv && parseFloat(response.receipts.igv) > 0) {
                        $('#edit-igv-checkbox').prop('checked', true);
                    } else {
                        $('#edit-igv-checkbox').prop('checked', false);
                    }

                    $('#edit_productos_container').empty();

                    response.receipts.purchased_others.forEach(function(producto, index) {
                        console.log(producto);
                        const fila = ` 
                            <div class="row fila_producto_edit mt-2">
                                <div class="col-12 col-lg-5">
                                    <div class="form-group">
                                        <label>Detalle</label>
                                        <input type="text" class="form-control" name="detail[]" placeholder="detalle" value="${producto.detail}">
                                    </div>
                                </div>
                                <div class="col-6 col-lg-2">
                                    <div class="form-group">
                                        <label>Cantidad</label>
                                        <input type="number" class="form-control stock-input" name="amount[]" placeholder="cantidad" value="${producto.amount}">
                                    </div>
                                </div>
                                <div class="col-6 col-lg-2">
                                    <div class="form-group">
                                        <label>Precio unitario</label>
                                        <input type="number" class="form-control" name="price_unit[]" placeholder="precio unitario" step="0.01" value="${producto.price_unit}">
                                    </div>
                                </div>
                                <div class="col-6 col-lg-2">
                                    <div class="form-group">
                                        <label>Precio total</label>
                                        <input type="number" class="form-control" name="total_price[]" placeholder="precio total" step="0.01" value="${producto.total_price}">
                                    </div>
                                </div>
                                <div class="col-12 col-lg-1 d-flex mb-2 flex-column">
                                    <label style="padding-bottom: 2px;">Eliminar</label>
                                    <button type="button" class="btn btn-danger btn_eliminar_editar w-100 d-flex justify-content-center">
                                        <i class="mdi mdi-delete-forever"></i>
                                    </button>
                                </div>
                            </div>
                        `;

                        const $fila = $(fila);
                        $('#edit_productos_container').append($fila);
                    });

                    $('#editProductOtherModal').modal('show');
                }
            });
        });
    </script>

    <!--editar-->
    <script>
        $(document).ready(function() {
            $("#editProductOtherForm").submit(function(e) {
                e.preventDefault();
                $(".error-message").text("");

                const expenseId = $("#expense_id").val();
                const formData = new FormData(this);

                formData.append("receipt_type", $("#edit_receipt_type").val());
                formData.append("number", $("#edit_number").val());
                formData.append("date", $("#edit_date").val());
                formData.append("description", $("#edit_description").val());
                formData.append("payment_type", $("#edit_payment_type").val());
                
                // Usar los nuevos campos de proveedor
                formData.append("id_supplier", $("#edit_supplier_id").val());
                formData.append("supplier_ruc", $("#edit_supplier_ruc_hidden").val() || $("#edit_supplier_ruc").val());
                
                formData.append("subtotal", $("#edit_subtotal").val());
                formData.append("igv", $("#edit_igv").val());
                formData.append("total", $("#edit_total").val());

                $("#edit_productos_container .fila_producto_edit").each(function(index) {
                    let detail = $(this).find('input[name="detail[]"]').val();
                    let amount = $(this).find('input[name="amount[]"]').val();
                    let price_unit = $(this).find('input[name="price_unit[]"]').val();
                    let total_price = $(this).find('input[name="total_price[]"]').val();

                    formData.append(`productos[${index}][detail]`, detail);
                    formData.append(`productos[${index}][amount]`, amount);
                    formData.append(`productos[${index}][price_unit]`, price_unit);
                    formData.append(`productos[${index}][total_price]`, total_price);
                });

                Swal.fire({
                    title: 'Actualizando...',
                    text: 'Por favor, espera.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '{{ route('PurchasedOther.update', '') }}/' + expenseId,
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        Swal.close();
                        Swal.fire({
                            icon: 'success',
                            title: 'Actualizado',
                            text: response.message,
                        }).then(() => {
                            $('#editProductOtherModal').modal('hide');
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.close();
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            let errorMessages = '';

                            $.each(errors, function(key, value) {
                                errorMessages += value[0] + '\n';
                                $(`#error-${key}`).text(value[0]);
                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Error de validación',
                                text: errorMessages
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Ocurrió un error inesperado.',
                            });
                        }
                    }
                });
            });
        });
    </script>

    <!--eliminar-->
    <script>
        $(document).on('click', '.deleteProductOtherButton', function(e) {
            e.preventDefault();
            let form = $(this).closest("form");
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción eliminará el gasto y no se podrá deshacer.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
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
                        url: form.attr('action'),
                        type: "POST",
                        data: form.serialize(),
                        success: function(response) {
                            Swal.fire({
                                title: 'Eliminado',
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
                                title: "Error " + xhr.status + " - " + xhr.statusText,
                                text: xhr.responseJSON.message || "No se pudo eliminar.",
                                icon: "error"
                            });
                        }
                    });
                }
            });
        });
    </script>

    <!--configurar la fecha-->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var pickerInicio = new Pikaday({
                field: document.getElementById('fecha-inicio'),
                format: 'YYYY-MM-DD',
                i18n: {
                    previousMonth: 'Mes anterior',
                    nextMonth: 'Mes siguiente',
                    months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto',
                        'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                    ],
                    weekdays: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                    weekdaysShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb']
                },
                toString(date) {
                    return date.toISOString().split('T')[0];
                }
            });
            
            var pickerFin = new Pikaday({
                field: document.getElementById('fecha-fin'),
                format: 'YYYY-MM-DD',
                i18n: {
                    previousMonth: 'Mes anterior',
                    nextMonth: 'Mes siguiente',
                    months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto',
                        'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                    ],
                    weekdays: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                    weekdaysShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb']
                },
                toString(date) {
                    return date.toISOString().split('T')[0];
                }
            });
        });
    </script>

    <!--paginacion-->
    <script>
        $(document).ready(function() {
            function fetchExpenses(url = "{{ route('PurchasedOther.content') }}") {
                let perPage = $('#datatable-length').val();
                let fechaInicio = $('#fecha-inicio').val();
                let fechaFin = $('#fecha-fin').val();
                let search = $('#search-input').val();

                if (fechaInicio && fechaFin && fechaInicio > fechaFin) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Fechas incorrectas',
                        text: 'La fecha de inicio no puede ser mayor que la fecha final.'
                    });
                    return;
                }

                $.ajax({
                    url: url,
                    data: {
                        per_page: perPage,
                        fecha_inicio: fechaInicio,
                        fecha_fin: fechaFin,
                        search: search
                    },
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        renderExpenses(response.expenses);
                        renderPagination(response.expenses);
                    }
                });
            }

            $('#datatable-length').on('change', function() {
                fetchExpenses();
            });
            $('#fecha-inicio, #fecha-fin').on('change', function() {
                fetchExpenses();
            });
            $('#search-input').on('input', function() {
                fetchExpenses();
            });

            $(document).on('click', '.pagination-link', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');
                fetchExpenses(url);
            });

            // FUNCIÓN CORREGIDA: renderExpenses con nombre de variable cambiado
            function renderExpenses(expenses) {
                let html = `<div class="col-12 p-0">
                    <div class="accordion accordion-bordered" id="accordion-2" role="tablist">`;

                // CAMBIO: expense por expenseItem para evitar conflicto de nombres
                (expenses.data || expenses).forEach(function(expenseItem) {
                    // Productos
                    let productosHtml = '';
                    if (expenseItem.receipts?.purchased_others?.length) {
                        expenseItem.receipts.purchased_others.forEach(function(purchasedOther) {
                            productosHtml += `
                                <div class="row align-items-center mb-4">
                                    <div class="col-6 mb-2 mb-md-0">
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle p-2 me-3 bg-teal-light">
                                                <i class="mdi mdi-package-variant-closed text-teal"></i>
                                            </div>
                                            <div>
                                                <div class="fw-medium">${purchasedOther.detail ?? '-'}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2 text-end">
                                        <span class="badge rounded-pill bg-teal-light text-teal">
                                            ${purchasedOther.amount ?? '-'}
                                        </span>
                                    </div>
                                    <div class="col-2 text-end">
                                        <span class="badge rounded-pill bg-teal-light text-teal">
                                            ${purchasedOther.price_unit ?? '-'}
                                        </span>
                                    </div>
                                    <div class="col-2 text-end fw-medium">
                                        ${purchasedOther.total_price ? parseFloat(purchasedOther.total_price).toFixed(2) : '-'}
                                    </div>
                                </div>
                            `;
                        });
                    } else {
                        productosHtml = `<div class="text-center text-muted mb-4">Sin productos</div>`;
                    }

                    // Información adicional
                    let infoAdicionalHtml = `
                        <div class="mt-4 pt-3 border-top">
                            <div class="card border-0 rounded-3" style="background-color: #f8f9fa;">
                                <div class="card-body p-3">
                                    <h6 class="mb-3 text-muted text-dark">Información Adicional</h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted text-dark">Método de pago:</span>
                                                <span class="fw-medium">${expenseItem.receipts?.payment_type ?? '-'}</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted text-dark">Fecha de emisión:</span>
                                                <span class="fw-medium">${expenseItem.date ?? '-'}</span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted text-dark">Tipo:</span>
                                                <span class="fw-medium">${expenseItem.expense_type ?? '-'}</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2">
                                                <span class="text-muted text-dark">Descripción:</span>
                                                <span class="fw-medium" style="text-align: end;">${expenseItem.description ?? '-'}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>`;

                    // Footer
                    let footerHtml = `
                        <div class="card-footer p-4" style="background-color: #f8f9fa;">
                            <div class="row">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <div class="small text-muted mb-1 text-dark">
                                        Recibo Registrada el ${expenseItem.date ?? '-'}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex flex-column align-items-md-end">
                                        <div class="d-flex justify-content-between text-muted w-100 w-md-75 mb-1 text-dark">
                                            <span>Subtotal:</span>
                                            <span>${expenseItem.receipts?.subtotal !== undefined ? parseFloat(expenseItem.receipts.subtotal).toFixed(2) : '0.00'}</span>
                                        </div>
                                        <div class="d-flex justify-content-between text-muted w-100 w-md-75 mb-1 text-dark">
                                            <span>Impuestos:</span>
                                            <span>${expenseItem.receipts?.igv !== undefined ? parseFloat(expenseItem.receipts.igv).toFixed(2) : '0.00'}</span>
                                        </div>
                                        <div class="d-flex justify-content-between w-100 w-md-75 mt-2 pt-2 border-top">
                                            <span class="fw-bold">Total:</span>
                                            <span class="fw-bold fs-5 text-teal">S/ ${expenseItem.receipts?.total !== undefined ? parseFloat(expenseItem.receipts.total).toFixed(2) : '0.00'}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>`;

                    // Card principal - SIN Blade directives
                    html += `
                        <div class="card border-0 shadow m-0 rounded-4 overflow-hidden mb-4">
                            <div class="card-header bg-teal text-white m-0 p-4" role="tab" id="heading-${expenseItem.id}">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div class="d-flex align-items-center">
                                        <i class="mdi mdi-file-document me-2 text-dark"></i>
                                        <h5 class="mb-0">
                                            <a data-bs-toggle="collapse"
                                                href="#collapse-${expenseItem.id}"
                                                aria-expanded="false"
                                                aria-controls="collapse-${expenseItem.id}"
                                                class="collapsed text-decoration-none text-dark">
                                                ${expenseItem.receipts?.receipt_type ?? ''}
                                                #${expenseItem.receipts?.number ?? ''} 
                                                <span>${expenseItem.description ?? ''}</span>
                                            </a>
                                        </h5>
                                    </div>
                                    <div class="d-flex gap-2">`;
                                    
                    // Verificar permisos usando variables globales
                  
                    
                    if (window.canEdit) {
                        html += `<button type="button" class="btn btn-sm btn-info editProductOtherButton" data-id="${expenseItem.id}" style="height: 35px;">
                                    <i class="mdi mdi-pencil"></i>
                                </button>`;
                    }
                    
                    if (window.canDelete) {
                        html += `<form action="{{ route('PurchasedOther.destroy', '') }}/${expenseItem.id}" method="POST" class="deletePurchasedForm" style="display:inline;">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="button" class="btn btn-sm btn-danger deleteProductOtherButton">
                                        <i class="mdi mdi-delete"></i>
                                    </button>
                                </form>`;
                    }
                                    
                    html += `            </div>
                                </div>
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <span class="badge rounded-pill badge-teal fs-13">
                                        <i class="mdi mdi-calendar me-1"></i>
                                        ${expenseItem.date ?? ''}
                                    </span>
                                    <span class="badge rounded-pill badge-teal fs-13">
                                        <i class="mdi mdi-package-variant-closed me-1"></i>
                                        ${(expenseItem.receipts?.purchased_others?.length ?? 0)} productos
                                    </span>
                                    <span class="badge rounded-pill badge-teal fs-13">
                                        <i class="mdi mdi-tag me-1"></i>
                                        ${expenseItem.receipts?.suppliers?.razon_social ?? 'Sin proveedor'}
                                    </span>
                                </div>
                            </div>
                            <div class="table-responsive" style="overflow-x: auto;" id="contenedor-card-${expenseItem.id}">  
                                <div style="min-width: 600px;">
                                    <div id="collapse-${expenseItem.id}" class="collapse"
                                        role="tabpanel"
                                        aria-labelledby="heading-${expenseItem.id}"
                                        data-bs-parent="#accordion-2">
                                        <div class="card-body p-4">
                                            <div class="row fw-medium text-muted mb-3 px-1">
                                                <div class="col-6 text-dark">Producto</div>
                                                <div class="col-2 text-end text-dark">Cantidad</div>
                                                <div class="col-2 text-end text-dark">Precio unitario</div>
                                                <div class="col-2 text-end text-dark">Subtotal</div>
                                            </div>
                                            <hr class="mb-4" style="background-color: #e9ecef; opacity: 0.7;">
                                            <div class="mb-4">
                                                ${productosHtml}
                                            </div>
                                            ${infoAdicionalHtml}
                                        </div>
                                        ${footerHtml}
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });

                html += `</div></div>`;
                $('#expenses-list').html(html);
            }

            function renderPagination(expenses) {
                let html = '';
                if (expenses.from !== undefined && expenses.to !== undefined && expenses.total !== undefined) {
                    html += `<div class="mb-2 ms-2 small text-muted">
                        Mostrando ${expenses.from} a ${expenses.to} de ${expenses.total} resultados
                    </div>`;
                }
                if (expenses.links) {
                    html += `<ul class="pagination justify-content-end">`;
                    expenses.links.forEach(function(link) {
                        if (link.url) {
                            html += `<li class="page-item${link.active ? ' active' : ''}">
                                <a class="page-link pagination-link" href="${link.url}">${link.label}</a>
                            </li>`;
                        } else {
                            html += `<li class="page-item disabled"><span class="page-link">${link.label}</span></li>`;
                        }
                    });
                    html += `</ul>`;
                }
                $('#pagination-container').html(html);
            }
        });
    </script>

    <!--imprimir contrato-->
    <script>
        $(document).on('click', '.imprimir-btn', function() {
            const targetId = $(this).data('target');
            const contenedor = document.getElementById(targetId);
            
            if (contenedor) {
                const contenido = contenedor.cloneNode(true);
                const contenedorImpresion = document.createElement('div');
                contenedorImpresion.id = 'contenedor-impresion';
                contenedorImpresion.appendChild(contenido);
                console.log(contenido);
                document.body.appendChild(contenedorImpresion);
                window.print();
                document.body.removeChild(contenedorImpresion);
            }
        });
    </script>

    <!-- Modal para crear proveedor -->
    <script>
        $(document).ready(function() {
            $("#createSupplierForm").submit(function(e) {
                e.preventDefault();
                $(".error-message").text("");
                const receiptType = $("#receipt_type_select").val();
                const ruc = $("#ruc").val();
                
                if (!receiptType) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tipo de recibo requerido',
                        text: 'Primero elige si es Boleta, Factura o Sin recibo.',
                    });
                    return;
                }

                if (receiptType === "Factura" || receiptType === "Boleta") {
                    if (!ruc || ruc.length < 8 || isNaN(ruc)) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'RUC inválido',
                            text: 'Debe ingresar 11 números para el RUC o 8 para dni.',
                        });
                        return;
                    }
                }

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
                    url: "{{ route('Proveedores.store') }}",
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
                        });

                        $('#modalCreateSupplier').modal('hide');
                        $('#createSupplierForm')[0].reset();

                        let $select = $('#id_supplier');
                        $select.empty();
                        $select.append('<option value="">Seleccione un proveedor</option>');
                        response.suppliers.forEach(function(supplier) {
                            $select.append(
                                `<option value="${supplier.id}"${response.proveedor.id == supplier.id ? ' selected' : ''}>${supplier.razon_social}${supplier.ruc}</option>`
                            );
                        });
                        $select.trigger('change'); // Si usas select2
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

    <!-- Modal para crear proveedor -->
    <script>
        function abrirModalSupplier() {
            var modal = new bootstrap.Modal(document.getElementById('modalCreateSupplier'), {
                backdrop: 'static',
                keyboard: false
            });
            modal.show();
        }
    </script>

    <!-- Consultar RUC -->
    <script>
        $(document).ready(function() {
            $('#consultRUC').on('click', function() {
                const ruc = $('#ruc').val();
                $(".error-message").text("");

                if (ruc === '') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'DNI/RUC requerido',
                        text: 'Por favor, ingresa un DNI o RUC válido.',
                    });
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

                        const data = response.rucData;
                        console.log(data); // Imprime todos los datos en consola

                        if (data) {
                            $('#razon_social').val(data.nombre);
                            $('#direccion').val(data.direccion);
                            $('#departamento').val(data.departamento);
                            $('#provincia').val(data.provincia);
                            $('#distrito').val(data.distrito);
                            $('#estado').val(data.estado);
                            $('#condicion').val(data.condicion);
                        } else if (response.dniData) {
                            const data = response.dniData;
                            // Concatenar nombres y apellidos para mostrar el nombre completo
                            $('#razon_social').val(data.nombreCompleto);
                            $('#direccion').val('');
                            $('#departamento').val('');
                            $('#provincia').val('');
                            $('#distrito').val('');
                            $('#estado').val('');
                            $('#condicion').val('');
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

        // Funciones de exportación
        function exportToExcel() {
            // Recopilar datos de los recibos mostrados
            const data = [];
            data.push(['Fecha', 'Tipo Recibo', 'Número', 'Proveedor', 'Detalle', 'Cantidad', 'P. Unitario', 'Subtotal', 'Total Recibo']);
            
            // Obtener datos del acordeón
            document.querySelectorAll('#accordion-2 .card').forEach(function(card) {
                const header = card.querySelector('.card-header');
                if (!header) return;
                
                // Obtener información del recibo del enlace
                const receiptLink = header.querySelector('h5 a');
                const receiptInfo = receiptLink ? receiptLink.textContent.trim() : '';
                
                // Obtener fecha del badge
                const dateBadge = header.querySelector('.badge .mdi-calendar');
                const date = dateBadge ? dateBadge.parentElement.textContent.replace(/.*📅\s*/, '').trim() : '';
                
                // Obtener proveedor del último badge
                const supplierBadge = header.querySelector('.badge:last-child');
                const supplier = supplierBadge ? supplierBadge.textContent.replace(/.*🏢\s*/, '').trim() : '';
                
                // Extraer tipo y número de recibo
                const receiptParts = receiptInfo.split('#');
                const receiptType = receiptParts[0] ? receiptParts[0].trim() : '';
                const receiptNumber = receiptParts[1] ? receiptParts[1].split(' ')[0].trim() : '';
                
                // Obtener total del recibo del footer
                const footer = card.querySelector('.card-footer');
                const totalElement = footer ? footer.querySelector('.fw-bold.fs-5.text-teal') : null;
                const total = totalElement ? totalElement.textContent.replace(/[^\d.,]/g, '').trim() : '';
                
                // Obtener detalles/productos del recibo
                const cardBody = card.querySelector('.card-body');
                if (cardBody) {
                    const detailRows = cardBody.querySelectorAll('.row.align-items-center.mb-4');
                    detailRows.forEach(function(row) {
                        const detailElement = row.querySelector('.fw-medium');
                        const detail = detailElement ? detailElement.textContent.trim() : '';
                        
                        const quantityElements = row.querySelectorAll('.badge.rounded-pill.bg-teal-light.text-teal');
                        const quantity = quantityElements[0] ? quantityElements[0].textContent.trim() : '';
                        const unitPrice = quantityElements[1] ? quantityElements[1].textContent.trim() : '';
                        
                        const subtotalElement = row.querySelector('.col-2.text-end.fw-medium');
                        const subtotal = subtotalElement ? subtotalElement.textContent.trim() : '';
                        
                        if (detail && quantity) {
                            data.push([date, receiptType, receiptNumber, supplier, detail, quantity, unitPrice, subtotal, total]);
                        }
                    });
                }
            });
            
            // Crear workbook
            const ws = XLSX.utils.aoa_to_sheet(data);
            const wscols = [
                { wch: 12 }, // Fecha
                { wch: 15 }, // Tipo Recibo
                { wch: 15 }, // Número
                { wch: 25 }, // Proveedor
                { wch: 30 }, // Detalle
                { wch: 10 }, // Cantidad
                { wch: 12 }, // P. Unitario
                { wch: 12 }, // Subtotal
                { wch: 12 }  // Total Recibo
            ];
            ws['!cols'] = wscols;
            
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Otros Gastos");
            
            // Generar nombre de archivo con filtros aplicados
            let filename = 'otros_gastos_';
            const fechaInicio = document.getElementById('fecha-inicio').value;
            const fechaFin = document.getElementById('fecha-fin').value;
            
            if (fechaInicio && fechaFin) {
                filename += `${fechaInicio}_a_${fechaFin}_`;
            }
            filename += new Date().toISOString().slice(0, 10) + '.xlsx';
            
            XLSX.writeFile(wb, filename);
        }

        function exportToCsv() {
            // Recopilar datos de los recibos mostrados
            const rows = [];
            rows.push(['Fecha', 'Tipo Recibo', 'Número', 'Proveedor', 'Detalle', 'Cantidad', 'P. Unitario', 'Subtotal', 'Total Recibo']);
            
            // Obtener datos del acordeón
            document.querySelectorAll('#accordion-2 .card').forEach(function(card) {
                const header = card.querySelector('.card-header');
                if (!header) return;
                
                // Obtener información del recibo del enlace
                const receiptLink = header.querySelector('h5 a');
                const receiptInfo = receiptLink ? receiptLink.textContent.trim() : '';
                
                // Obtener fecha del badge
                const dateBadge = header.querySelector('.badge .mdi-calendar');
                const date = dateBadge ? dateBadge.parentElement.textContent.replace(/.*📅\s*/, '').trim() : '';
                
                // Obtener proveedor del último badge
                const supplierBadge = header.querySelector('.badge:last-child');
                const supplier = supplierBadge ? supplierBadge.textContent.replace(/.*🏢\s*/, '').trim() : '';
                
                // Extraer tipo y número de recibo
                const receiptParts = receiptInfo.split('#');
                const receiptType = receiptParts[0] ? receiptParts[0].trim() : '';
                const receiptNumber = receiptParts[1] ? receiptParts[1].split(' ')[0].trim() : '';
                
                // Obtener total del recibo del footer
                const footer = card.querySelector('.card-footer');
                const totalElement = footer ? footer.querySelector('.fw-bold.fs-5.text-teal') : null;
                const total = totalElement ? totalElement.textContent.replace(/[^\d.,]/g, '').trim() : '';
                
                // Obtener detalles/productos del recibo
                const cardBody = card.querySelector('.card-body');
                if (cardBody) {
                    const detailRows = cardBody.querySelectorAll('.row.align-items-center.mb-4');
                    detailRows.forEach(function(row) {
                        const detailElement = row.querySelector('.fw-medium');
                        const detail = detailElement ? detailElement.textContent.trim() : '';
                        
                        const quantityElements = row.querySelectorAll('.badge.rounded-pill.bg-teal-light.text-teal');
                        const quantity = quantityElements[0] ? quantityElements[0].textContent.trim() : '';
                        const unitPrice = quantityElements[1] ? quantityElements[1].textContent.trim() : '';
                        
                        const subtotalElement = row.querySelector('.col-2.text-end.fw-medium');
                        const subtotal = subtotalElement ? subtotalElement.textContent.trim() : '';
                        
                        if (detail && quantity) {
                            rows.push([`"${date}"`, `"${receiptType}"`, `"${receiptNumber}"`, `"${supplier}"`, `"${detail}"`, `"${quantity}"`, `"${unitPrice}"`, `"${subtotal}"`, `"${total}"`]);
                        }
                    });
                }
            });
            
            // Convertir a CSV
            const csvContent = rows.map(row => row.join(',')).join('\n');
            
            // Crear blob y descargar
            const blob = new Blob(['\ufeff' + csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            
            // Generar nombre de archivo con filtros aplicados
            let filename = 'otros_gastos_';
            const fechaInicio = document.getElementById('fecha-inicio').value;
            const fechaFin = document.getElementById('fecha-fin').value;
            
            if (fechaInicio && fechaFin) {
                filename += `${fechaInicio}_a_${fechaFin}_`;
            }
            filename += new Date().toISOString().slice(0, 10) + '.csv';
            
            link.setAttribute('download', filename);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function exportToPdf() {
            // Construir URL con filtros aplicados
            let url = "{{ route('purchased-others.export.pdf') }}";
            const fechaInicio = document.getElementById('fecha-inicio').value;
            const fechaFin = document.getElementById('fecha-fin').value;
            const search = document.getElementById('search-input').value;
            
            const params = new URLSearchParams();
            if (fechaInicio) params.append('fecha_inicio', fechaInicio);
            if (fechaFin) params.append('fecha_fin', fechaFin);
            if (search) params.append('search', search);
            
            if (params.toString()) {
                url += '?' + params.toString();
            }
            
            // Abrir en nueva ventana
            window.open(url, '_blank');
        }

        function captureScreen() {
            const element = document.getElementById('expenses-list');
            
            html2canvas(element, {
                scale: 2,
                useCORS: true,
                allowTaint: true,
                backgroundColor: '#ffffff',
                height: element.scrollHeight,
                width: element.scrollWidth
            }).then(function(canvas) {
                // Crear enlace de descarga
                const link = document.createElement('a');
                link.download = 'otros_gastos_captura_' + new Date().toISOString().slice(0, 10) + '.png';
                link.href = canvas.toDataURL();
                link.click();
            }).catch(function(error) {
                console.error('Error al capturar la pantalla:', error);
                alert('Error al generar la captura de pantalla');
            });
        }
    </script>

    <!-- Script para consultar proveedores por RUC/DNI -->
    <script>
        $(document).ready(function() {
            // Función para buscar proveedor en CREATE
            $('#btn-buscar-proveedor').on('click', function() {
                buscarProveedor();
            });

            // Función para buscar proveedor en EDIT
            $('#edit-btn-buscar-proveedor').on('click', function() {
                buscarProveedorEdit();
            });

            // Limpiar información cuando se modifica el campo - CREATE
            $('#supplier_ruc').on('input', function() {
                $('#supplier_id').val('');
                $('#supplier_ruc_hidden').val('');
                $('#supplier_name_display').val('').css({
                    'background-color': '#f8f9fa',
                    'color': '#6c757d'
                });
            });

            // Limpiar información cuando se modifica el campo - EDIT
            $('#edit_supplier_ruc').on('input', function() {
                $('#edit_supplier_id').val('');
                $('#edit_supplier_ruc_hidden').val('');
                $('#edit_supplier_name_display').val('').css({
                    'background-color': '#f8f9fa',
                    'color': '#6c757d'
                });
            });

            function buscarProveedor() {
                const ruc = $('#supplier_ruc').val().trim();

                if (!ruc) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campo requerido',
                        text: 'Por favor, ingrese un RUC o DNI.',
                    });
                    return;
                }

                if (ruc.length < 8) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'RUC/DNI inválido',
                        text: 'El DNI debe tener 8 dígitos y el RUC 11 dígitos.',
                    });
                    return;
                }

                // Mostrar loading
                Swal.fire({
                    title: 'Buscando proveedor...',
                    text: 'Por favor, espera.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('Supplier.searchByRuc') }}",
                    type: "GET",
                    data: {
                        ruc: ruc
                    },
                    success: function(response) {
                        Swal.close();

                        if (response.success && response.supplier) {
                            // Proveedor encontrado en BD
                            $('#supplier_id').val(response.supplier.id);
                            $('#supplier_ruc_hidden').val(''); // No necesario cuando ya existe
                            $('#supplier_name_display').val(`✓ ${response.supplier.razon_social}`).css({
                                'background-color': '#d4edda',
                                'color': '#155724',
                                'border-color': '#c3e6cb'
                            });
                        } else if (response.external_data) {
                            // Proveedor no en BD, pero encontrado en API externa
                            $('#supplier_id').val(''); // No hay ID aún
                            $('#supplier_ruc_hidden').val(ruc); // Guardar RUC para crear automáticamente
                            const supplierName = response.external_data.razon_social || response.external_data
                                .nombreComercial || 'Sin nombre';
                            $('#supplier_name_display').val(
                                `⚠ ${supplierName} (Se creará automáticamente)`).css({
                                'background-color': '#fff3cd',
                                'color': '#856404',
                                'border-color': '#ffeaa7'
                            });
                        } else {
                            // No encontrado en ningún lado
                            $('#supplier_id').val('');
                            $('#supplier_ruc_hidden').val('');
                            $('#supplier_name_display').val('✗ Proveedor no encontrado').css({
                                'background-color': '#f8d7da',
                                'color': '#721c24',
                                'border-color': '#f5c6cb'
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error al consultar el proveedor.',
                        });
                    }
                });
            }

            function buscarProveedorEdit() {
                const ruc = $('#edit_supplier_ruc').val().trim();

                if (!ruc) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campo requerido',
                        text: 'Por favor, ingrese un RUC o DNI.',
                    });
                    return;
                }

                if (ruc.length < 8) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'RUC/DNI inválido',
                        text: 'El DNI debe tener 8 dígitos y el RUC 11 dígitos.',
                    });
                    return;
                }

                // Mostrar loading
                Swal.fire({
                    title: 'Buscando proveedor...',
                    text: 'Por favor, espera.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('Supplier.searchByRuc') }}",
                    type: "GET",
                    data: {
                        ruc: ruc
                    },
                    success: function(response) {
                        Swal.close();

                        if (response.success && response.supplier) {
                            // Proveedor encontrado en BD
                            $('#edit_supplier_id').val(response.supplier.id);
                            $('#edit_supplier_ruc_hidden').val(''); // No necesario cuando ya existe
                            $('#edit_supplier_name_display').val(`✓ ${response.supplier.razon_social}`).css({
                                'background-color': '#d4edda',
                                'color': '#155724',
                                'border-color': '#c3e6cb'
                            });
                        } else if (response.external_data) {
                            // Proveedor no en BD, pero encontrado en API externa
                            $('#edit_supplier_id').val(''); // No hay ID aún
                            $('#edit_supplier_ruc_hidden').val(ruc); // Guardar RUC para crear automáticamente
                            const supplierName = response.external_data.razon_social || response.external_data
                                .nombreComercial || 'Sin nombre';
                            $('#edit_supplier_name_display').val(
                                `⚠ ${supplierName} (Se creará automáticamente)`).css({
                                'background-color': '#fff3cd',
                                'color': '#856404',
                                'border-color': '#ffeaa7'
                            });
                        } else {
                            // No encontrado en ningún lado
                            $('#edit_supplier_id').val('');
                            $('#edit_supplier_ruc_hidden').val('');
                            $('#edit_supplier_name_display').val('✗ Proveedor no encontrado').css({
                                'background-color': '#f8d7da',
                                'color': '#721c24',
                                'border-color': '#f5c6cb'
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error al consultar el proveedor.',
                        });
                    }
                });
            }

            // Permitir solo números
            $('#supplier_ruc, #edit_supplier_ruc').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        });
    </script>
@endsection
