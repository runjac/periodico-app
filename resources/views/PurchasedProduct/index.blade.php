@extends('include.template')
@php
    $rol = Auth::user()->rol;
@endphp
@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-info text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Compra de productos
        </h3>
        <nav aria-label="breadcrumb" class="d-flex align-items-center gap-2">
            @if ($rol && tienePermiso($rol, 'Egresos Productos', 'registrar'))
                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                    data-bs-target="#exampleModal-2">Registro<i class="mdi mdi-play-circle ms-1"></i></button>
            @endif
{{-- 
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
            </ul> --}}
        </nav>
    </div>


    <div class="row">

        <div class="card" bis_skin_checked="1">

            <div class="card-body" bis_skin_checked="1" style="padding: 20px 5px 20px 5px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Lista de gastos</h4>
                    @if ($rol && tienePermiso($rol, 'Egresos Productos', 'reporte'))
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
                            <option value="1" selected>1</option>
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
                        <!-- Código mejorado manteniendo variables originales -->

                        <div class="">
                            <div class="p-3">
                                <div class="row">
                                    <div class="col-12 p-0">
                                        <div id="expenses-list">
                                            <div class="accordion accordion-bordered" id="accordion-2" role="tablist">
                                                @foreach ($expenses as $expense)
                                                    <div class="card border-0 shadow m-0 rounded-4 overflow-hidden mb-4">
                                                        <!-- Header -->
                                                        <div class="card-header bg-teal text-white m-0 p-4" role="tab"
                                                            id="heading-{{ $expense->id }}">
                                                            <div
                                                                class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                                <div class="d-flex align-items-center">
                                                                    <i class="mdi mdi-file-document me-2 text-dark"></i>
                                                                    <h5 class="mb-0 ">
                                                                        <a data-bs-toggle="collapse"
                                                                            href="#collapse-{{ $expense->id }}"
                                                                            aria-expanded="false"
                                                                            aria-controls="collapse-{{ $expense->id }}"
                                                                            class="collapsed  text-decoration-none text-dark"
                                                                            style="">
                                                                            {{ $expense->receipts->receipt_type }}
                                                                            #{{ $expense->receipts->number }} &nbsp;
                                                                            &nbsp;&nbsp;&nbsp;&nbsp;
                                                                        </a>
                                                                    </h5>
                                                                </div>
                                                                <div class="d-flex gap-2">
                                                                    {{-- @if ($rol && tienePermiso($rol, 'Egresos Productos', 'reporte'))
                                                                        <button class="btn btn-sm btn-teal">
                                                                            <i class="mdi mdi-printer"></i>
                                                                        </button>
                                                                    @endif --}}

                                                                    @if ($rol && tienePermiso($rol, 'Egresos Productos', 'editar'))
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-info editControlButton"
                                                                            data-id="{{ $expense->id }}">
                                                                            <i class="mdi mdi-pencil"></i>
                                                                        </button>
                                                                    @endif
                                                                    @if ($rol && tienePermiso($rol, 'Egresos Productos', 'eliminar'))
                                                                        <form
                                                                            action="{{ route('PurchasedProduct.destroy', $expense->id) }}"
                                                                            method="POST" class="d-inline"
                                                                            style="height: 20px;">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-danger deleteControl">
                                                                                <i class="mdi mdi-delete"></i>
                                                                            </button>
                                                                        </form>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div class="d-flex flex-wrap gap-2 mt-3">
                                                                <span class="badge rounded-pill badge-teal fs-13">
                                                                    <i class="mdi mdi-calendar me-1"></i>
                                                                    {{ $expense->date }}
                                                                </span>
                                                                <span class="badge rounded-pill badge-teal fs-13">
                                                                    <i class="mdi mdi-package-variant-closed me-1"></i>
                                                                    {{ $expense->receipts->purchasedProducts->count() }}
                                                                    productos
                                                                </span>
                                                                <span class="badge rounded-pill badge-teal fs-13">
                                                                    <i class="mdi mdi-tag me-1"></i>
                                                                    {{ $expense->receipts->suppliers->razon_social ?? 'Sin proveedor' }}
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <!-- Products -->
                                                        <div class="table-responsive" style="overflow-x: auto;">
                                                            <div style="min-width: 600px;">
                                                                <div id="collapse-{{ $expense->id }}" class="collapse"
                                                                    role="tabpanel"
                                                                    aria-labelledby="heading-{{ $expense->id }}"
                                                                    data-bs-parent="#accordion-2">
                                                                    <div class="card-body p-4">
                                                                        <div class="row fw-medium text-muted  mb-3 px-1">
                                                                            <div class="col-6 text-dark">Producto</div>
                                                                            <div class="col-3 text-end text-dark">Cantidad
                                                                            </div>
                                                                            <div class="col-3 text-end text-dark">Subtotal
                                                                            </div>
                                                                        </div>

                                                                        <hr class="mb-4"
                                                                            style="background-color: #e9ecef; opacity: 0.7;">

                                                                        <div class="mb-4">
                                                                            @foreach ($expense->receipts->purchasedProducts as $purchasedProduct)
                                                                                <div class="row align-items-center mb-4">
                                                                                    <div class="col-6 mb-2 mb-md-0">
                                                                                        <div
                                                                                            class="d-flex align-items-center">
                                                                                            <div
                                                                                                class="rounded-circle p-2 me-3 bg-teal-light">
                                                                                                <i
                                                                                                    class="mdi mdi-package-variant-closed text-teal"></i>
                                                                                            </div>
                                                                                            <div>
                                                                                                <div class="fw-medium">
                                                                                                    {{ $purchasedProduct->product ? $purchasedProduct->product->name : '-' }}
                                                                                                </div>
                                                                                                <div
                                                                                                    class="small text-muted">
                                                                                                    ID:
                                                                                                    {{ $purchasedProduct->product ? $purchasedProduct->product->code : '-' }}
                                                                                                </div>

                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-3 text-end">
                                                                                        <span
                                                                                            class="badge rounded-pill bg-teal-light text-teal">
                                                                                            {{ $purchasedProduct->quantity }}
                                                                                            u
                                                                                        </span>
                                                                                    </div>

                                                                                    <div class="col-3 text-end fw-medium">
                                                                                        {{ number_format($purchasedProduct->total_price, 2) }}
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>

                                                                        <!-- Información Adicional -->
                                                                        <div class="mt-4 pt-3 border-top">
                                                                            <div class="card border-0 rounded-3"
                                                                                style="background-color: #f8f9fa;">
                                                                                <div class="card-body p-3">
                                                                                    <h6 class="mb-3 text-muted">Información
                                                                                        Adicional</h6>
                                                                                    <div class="row g-3">
                                                                                        <div class="col-md-6">
                                                                                            <div
                                                                                                class="d-flex justify-content-between mb-2">
                                                                                                <span
                                                                                                    class="text-muted text-dark">Método
                                                                                                    de pago:</span>
                                                                                                <span
                                                                                                    class="fw-medium">{{ $expense->receipts->payment_type }}</span>
                                                                                            </div>
                                                                                            <div
                                                                                                class="d-flex justify-content-between mb-2">
                                                                                                <span
                                                                                                    class="text-muted text-dark">Fecha
                                                                                                    de emisión:</span>
                                                                                                <span
                                                                                                    class="fw-medium">{{ $expense->date }}</span>
                                                                                            </div>
                                                                                            {{-- <div class="d-flex justify-content-between">
                                                                                        <span class="text-muted">Operador:</span>
                                                                                        <span class="fw-medium">{{ $expense->user->name ?? 'Admin' }}</span>
                                                                                    </div> --}}
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div
                                                                                                class="d-flex justify-content-between mb-2">
                                                                                                <span
                                                                                                    class="text-muted text-dark">Tipo:</span>
                                                                                                <span
                                                                                                    class="fw-medium">{{ $expense->expense_type }}</span>
                                                                                            </div>
                                                                                            <div
                                                                                                class="d-flex justify-content-between mb-2">
                                                                                                <span
                                                                                                    class="text-muted text-dark">Descripcion:</span>
                                                                                                <span class="fw-medium"
                                                                                                    style="text-align: end;">{{ $expense->description ?? '-' }}</span>
                                                                                            </div>
                                                                                            {{-- <div class="d-flex justify-content-between">
                                                                                        <span class="text-muted">Estado:</span>
                                                                                        <span class="fw-medium text-teal">{{ $expense->status ?? 'Completada' }}</span>
                                                                                    </div> --}}
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>


                                                                    </div>

                                                                    <!-- Footer -->
                                                                    <div class="card-footer p-4"
                                                                        style="background-color: #f8f9fa;">
                                                                        <div class="row">
                                                                            <div class="col-md-6 mb-3 mb-md-0">
                                                                                <div
                                                                                    class="small text-muted mb-1 text-dark">
                                                                                    Recibo Registrada el
                                                                                    {{ $expense->date }}</div>
                                                                                {{-- <div class="small text-muted">Gracias por su compra</div> --}}
                                                                            </div>
                                                                            <div class="col-md-6">
                                                                                <div
                                                                                    class="d-flex flex-column align-items-md-end">
                                                                                    <div
                                                                                        class="d-flex justify-content-between text-muted w-100 w-md-75 mb-1 text-dark">
                                                                                        <span>Subtotal:</span>
                                                                                        <span>{{ number_format($expense->receipts->subtotal, 2) }}</span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="d-flex justify-content-between text-muted w-100 w-md-75 mb-1 text-dark">
                                                                                        <span>Impuestos:</span>
                                                                                        <span>{{ number_format($expense->receipts->igv, 2) }}</span>
                                                                                    </div>
                                                                                    <div
                                                                                        class="d-flex justify-content-between w-100 w-md-75 mt-2 pt-2 border-top">
                                                                                        <span class="fw-bold">Total:</span>
                                                                                        <span
                                                                                            class="fw-bold fs-5 text-teal">${{ number_format($expense->receipts->total, 2) }}</span>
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
    </div>

    @include('PurchasedProduct.create')
    @extends('PurchasedProduct.edit')
    @extends('PurchasedProduct.tutoriales')
@endsection

@section('script')
    <!-- datos que llegan -->
    <script>
        const expense = @json($expenses);
        console.log(expense);
    </script>


    <!--funcione los select busqueda y bliquerar input number-->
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

            $('#editProductModal').on('shown.bs.modal', function() {
                $('.js-example-basic-single').select2({
                    dropdownParent: $('#editProductModal')
                });


                $('#receipt_type').on('change', function() {
                    const selectedValue = $(this).val();
                    const input = $('#number_input');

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
        document.getElementById('btn-agregar-producto').addEventListener('click', function(e) {
            e.preventDefault();

            const fila = document.createElement('div');
            fila.className = 'row fila-producto mt-2';

            fila.innerHTML = `
                <div class="col-12 col-lg-3 ">
                    <div class="form-group d-flex flex-column">
                        <label>Selecciona un producto</label>
                        <select class="js-example-basic-single select-producto form-select" name="id_product[]">
                             <option value="">Seleciona un producto</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                    
                <div class="col-12 col-lg-3">
                    <div class="form-group">
                        <label>Cantidad</label>
                        <input type="number" class="form-control" name="quantity[]" placeholder="Cantidad">
                    </div>
                </div>
                    
                <div class="col-6  col-lg-3">
                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" class="form-control stock-input" name="stock[]" placeholder="Stock" readonly>
                    </div>
                </div>
                <div class="col-6  col-lg-2">
                    <div class="form-group">
                        <label>Precio</label>
                        <input type="number" class="form-control" name="total_price[]" placeholder="precio total" step="0.01">
                    </div>
                </div>
                    
                <div class="col-12  col-lg-1 d-flex mb-2 flex-column">
                    <label style="padding-bottom: 2px;">Eliminar</label>
                    <button type="button" class="btn btn-danger btn-eliminar w-100 d-flex justify-content-center">
                        <i class="mdi mdi-delete-forever"></i>
                    </button>
                </div>
        `;

            document.getElementById('productos-container').appendChild(fila);

            // Inicializar select2
            const nuevoSelect = $(fila).find('.js-example-basic-single');
            nuevoSelect.select2({
                dropdownParent: $('#exampleModal-2')
            });




            // Al cambiar selección, actualizar las demás
            nuevoSelect.on('change', function() {
                actualizarOpcionesDisponibles();
            });

            actualizarOpcionesDisponibles();

        });


        // Función para desactivar los select selecionados
        function actualizarOpcionesDisponibles() {
            let valoresSeleccionados = [];

            // Recolectar todos los valores seleccionados
            $('.js-example-basic-single').each(function() {
                const val = $(this).val();
                if (val) {
                    valoresSeleccionados.push(val);
                }
            });

            // Deshabilitar opciones seleccionadas en otros select
            $('.js-example-basic-single').each(function() {
                const select = $(this);
                select.find('option').each(function() {
                    const option = $(this);
                    if (valoresSeleccionados.includes(option.val()) && option.val() !== select.val()) {
                        option.prop('disabled', true);
                    } else {
                        option.prop('disabled', false);
                    }
                });
            });
        }


        // Eliminar fila
        //se selecionar el div padre
        //Se usa delegación de eventos porque .btn-eliminar se genera dinámicamente.
        document.getElementById('productos-container').addEventListener('click', function(e) {
            //closest('.btn-eliminar') identifica si el clic vino de un botón válido, directo o indirecto.
            if (e.target.closest('.btn-eliminar')) {
                e.preventDefault();
                const fila = e.target.closest('.fila-producto'); //eliminar los div hijos
                fila.remove();
                actualizarOpcionesDisponibles();
            }
        });
    </script>

    <!--buscar el stock de un select-->
    <script>
        $(document).on('change', '.select-producto', function() {
            const productId = $(this).val();
            const filaActual = $(this).closest('.fila-producto');
            const stockInput = filaActual.find('input[name="stock[]"]');

            if (productId) {
                // Realizar la consulta AJAX para obtener el stock
                $.ajax({
                    url: "{{ route('consultar.stock') }}",
                    type: "GET",
                    data: {
                        id_product: productId
                    },
                    success: function(response) {
                        // Actualizar el campo de stock con el valor recibido
                        stockInput.val(response.stock);
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        stockInput.val('');
                    }
                });
            } else {
                // Si no hay producto seleccionado, limpiar el campo stock
                stockInput.val('');
            }
        });
    </script>

    <!--sacar el total igv y total y sumar el stock con cantidad-->
    <script>
        // document.addEventListener('change', function (e) {
        //     if (e.target.classList.contains('form-check-input')) {
        //         const subtotalInput = document.querySelector('input[name="subtotal"]');
        //         const igvInput = document.querySelector('input[name="igv"]');

        //         const subtotal = parseFloat(subtotalInput.value) || 0;

        //         if (e.target.checked) {
        //             const igv = subtotal * 0.18;
        //             igvInput.value = igv.toFixed(2);
        //         } else {
        //             igvInput.value = 0;
        //         }
        //     }
        // });
//cuando presionas en el checkbox - modificado
$(document).on('change', '.form-check-input', function() {
    let totalPrice = 0;
    let subtotal = 0;
    let igv = 0;

    // Primero calculamos la suma total de todos los precios
    $('input[name="total_price[]"]').each(function() {
        const valor = parseFloat($(this).val());
        if (!isNaN(valor)) {
            totalPrice += valor;
        }
    });

    if ($(this).is(':checked')) {
        // Si el checkbox está activado:
        // subtotal = precio sin IGV (precio / 1.18)
        // igv = precio * 0.18 / 1.18
        subtotal = totalPrice / 1.18; // Precio sin IGV
        igv = subtotal * 0.18;       // IGV del 18%
    } else {
        // Si el checkbox está desactivado:
        // subtotal = suma directa de precios
        // igv = 0
        subtotal = totalPrice;
        igv = 0;
    }

    $('input[name="subtotal"]').val(subtotal.toFixed(2));
    $('input[name="igv"]').val(igv.toFixed(2));
    $('#total').val((subtotal + igv).toFixed(2));
});

//sacar el total y el igv - modificado
$(document).on('input', 'input[name="total_price[]"]', function() {
    let totalPrice = 0;
    let subtotal = 0;
    let igv = 0;

    // Recorre todos los campos de total_price[]
    $('input[name="total_price[]"]').each(function() {
        const valor = parseFloat($(this).val());
        if (!isNaN(valor)) {
            totalPrice += valor;
        }
    });

    // Verifica si el checkbox está activado
    if ($('.form-check-input').is(':checked')) {
        // Si está activado: calcular precio sin IGV
        subtotal = totalPrice / 1.18; // Precio sin IGV
        igv = subtotal * 0.18;       // IGV del 18%
    } else {
        // Si está desactivado: suma directa
        subtotal = totalPrice;
        igv = 0;
    }

    $('input[name="subtotal"]').val(subtotal.toFixed(2));
    $('input[name="igv"]').val(igv.toFixed(2));
    $('#total').val((subtotal + igv).toFixed(2));
});

           //create - modificado
        $(document).on('change', '.form-check-input-create', function() {
            let totalPrice = 0;
            let subtotal = 0;
            let igv = 0;
        
            // Primero calculamos la suma total de todos los precios
            $('input[name="total_price[]"]').each(function() {
                const valor = parseFloat($(this).val());
                if (!isNaN(valor)) {
                    totalPrice += valor;
                }
            });
        
            if ($(this).is(':checked')) {
                // Si el checkbox está activado:
                // subtotal = precio sin IGV (precio / 1.18)
                // igv = precio * 0.18 / 1.18
                subtotal = totalPrice / 1.18; // Precio sin IGV
                igv = subtotal * 0.18;       // IGV del 18%
            } else {
                // Si el checkbox está desactivado:
                // subtotal = suma directa de precios
                // igv = 0
                subtotal = totalPrice;
                igv = 0;
            }
        
            $('input[name="subtotales"]').val(subtotal.toFixed(2));
            $('input[name="igvs"]').val(igv.toFixed(2));
            $('#totales').val((subtotal + igv).toFixed(2));
        });
        
        //sacar el total y el igv - modificado
        $(document).on('input', 'input[name="total_price[]"]', function() {
            let totalPrice = 0;
            let subtotal = 0;
            let igv = 0;
        
            // Recorre todos los campos de total_price[]
            $('input[name="total_price[]"]').each(function() {
                const valor = parseFloat($(this).val());
                if (!isNaN(valor)) {
                    totalPrice += valor;
                }
            });
        
            // Verifica si el checkbox está activado
            if ($('.form-check-input-create').is(':checked')) {
                // Si está activado: calcular precio sin IGV
                subtotal = totalPrice / 1.18; // Precio sin IGV
                igv = subtotal * 0.18;       // IGV del 18%
            } else {
                // Si está desactivado: suma directa
                subtotal = totalPrice;
                igv = 0;
            }
        
            $('input[name="subtotales"]').val(subtotal.toFixed(2));
            $('input[name="igvs"]').val(igv.toFixed(2));
            $('#totales').val((subtotal + igv).toFixed(2));
        });
    </script>

    <!--registrar-->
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
                formData.append("date", $("#dates").val());
                formData.append("receipt_type", $("#receipt_type_select").val());
                formData.append("number", $("#receipt_number_input").val());
                formData.append("description", $("#descriptions").val());
                formData.append("payment_type", $("#payment_type").val());
                
                // Usar los nuevos campos de proveedor
                formData.append("id_supplier", $("#supplier_id").val());
                formData.append("supplier_ruc", $("#supplier_ruc_hidden").val() || $("#supplier_ruc").val());

                $(".fila-producto").each(function(index) {
                    //busca el input con el ndame id producto
                    let id_product = $(this).find('select[name="id_product[]"]').val();
                    let quantity = $(this).find('input[name="quantity[]"]').val();
                    let stock = $(this).find('input[name="stock[]"]').val();
                    let total_price = $(this).find('input[name="total_price[]"]').val();

                    formData.append(`productos[${index}][id_product]`, id_product);
                    formData.append(`productos[${index}][quantity]`, quantity);
                    formData.append(`productos[${index}][stock]`, stock);
                    formData.append(`productos[${index}][total_price]`, total_price);

                });

                formData.append("subtotal", $("#subtotales").val());
                formData.append("igv", $("#igvs").val());
                formData.append("total", $("#totales").val());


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
                    url: "{{ route('PurchasedProduct.store') }}",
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
                        let errorMessage = '';

                        // Concatenar los errores de validación en un solo mensaje
                        $.each(errors, function(key, value) {
                            errorMessage += value[0] +
                                '<br>'; // Añadir un salto de línea después de cada mensaje
                            $(`[data-error="${key}"]`).text(value[0]);
                        });

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            html: errorMessage, // Mostrar todos los errores en el Swal
                            timer: 5000, // Puedes ajustar el tiempo si lo deseas
                            showConfirmButton: true
                        });
                    }

                });

            })
        });
    </script>

    <!--show-->
    <script>
        $(document).on('click', '.editControlButton', function() {

            var controlId = $(this).data('id');
            $(".error-message").text("");
            $.ajax({
                url: '{{ route('PurchasedProduct.show', '') }}/' + controlId,
                type: "GET",
                success: function(response) {
                    console.log(response);
                    $('#expense_id').val(response.id);
                    $('#receipt_type').val(response.receipts.receipt_type);
                    $('#number_input').val(response.receipts.number);
                    let fecha = response.date.trim(); // Elimina espacios
                    $('#date').val(fecha);
                    $('#description').val(response.description);
                    $('#edit_payment_type').val(response.receipts.payment_type);
                    
                    // Configurar los campos de proveedor del nuevo sistema
                    $('#edit_supplier_id').val(response.receipts.id_supplier);
                    if (response.receipts.suppliers) {
                        $('#edit_supplier_ruc').val(response.receipts.suppliers.ruc || response.receipts.suppliers.dni || '');
                        $('#edit_supplier_name_display').val(`✓ ${response.receipts.suppliers.ruc || response.receipts.suppliers.dni || ''} - ${response.receipts.suppliers.razon_social}`).css({
                            'background-color': '#d4edda',
                            'color': '#155724',
                            'border-color': '#c3e6cb'
                        });
                    } else {
                        $('#edit_supplier_ruc').val('');
                        $('#edit_supplier_name_display').val('').css({
                            'background-color': '#f8f9fa',
                            'color': '#6c757d'
                        });
                    }
                    
                    $('#subtotal').val(response.receipts.subtotal);
                    $('#igv').val(response.receipts.igv);
                    $('#total').val(response.receipts.total);

                    $('#edit-productos-container').empty();

                    response.receipts.purchased_products.forEach(function(producto, index) {

                        const fila = ` 
                            <div class="row fila-producto-edit">

                                <div class="col-12 col-lg-3 ">
                                    <div class="form-group d-flex flex-column">
                                        <label>Selecciona un producto</label>
                                        <select class="js-example-basic-single form-select edit-select" name="id_product[]">
                                                <option value="${producto.id_product}" selected>${producto.product.name}</option>
                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                </div>
                                    
                                <div class="col-6 col-lg-3">
                                    <div class="form-group">
                                        <label>Cantidad</label>
                                        <input type="number" class="form-control" name="quantity[]" placeholder="Cantidad" value="${producto.quantity}">
                                        <input type="hidden" class="form-control" name="stock_anterior[]" placeholder="Cantidad" value="${producto.quantity}">
                                    </div>
                                </div>
                                <div class="col-6 col-lg-2">
                                    <div class="form-group">
                                        <label>Stock actualizado</label>
                                        <input type="number" class="form-control" name="stocktotal[]" placeholder="Cantidad" value="${producto.product.stock.stock}" >
                                    </div>
                                </div>
                                    
                                <div class="col-12  col-lg-2 d-none">
                                    <div class="form-group">
                                        <label>Stock actual</label>
                                        <input type="number" class="form-control stock-input" name="stock[]" placeholder="Stock" value="${producto.product.stock.stock}" readonly>
                                    </div>
                                </div>
                                <div class="col-6  col-lg-2">
                                    <div class="form-group">
                                        <label>Precio</label>
                                        <input type="number" class="form-control" name="total_price[]" placeholder="precio total" value="${producto.total_price}" step="0.01">
                                    </div>
                                </div>
                                <div class="col-12  col-lg-2 d-flex mb-2 flex-column">
                                    <label style="padding-bottom: 2px;">Eliminar</label>
                                    <button type="button" class="btn btn-danger btn-eliminar w-100 d-flex justify-content-center">
                                        <i class="mdi mdi-delete-forever"></i>
                                    </button>
                                </div>

                            </div>
                                
                            `;

                        const $fila = $(fila);
                        $('#edit-productos-container').append($fila);

                    });

                    $('#editProductModal').modal('show');
                }

            });
        });
    </script>

    <!-- consultando el stock edit -->
    <script>
        $(document).on('change', '.edit-select', function() {
            const productId = $(this).val();
            const filaActual = $(this).closest('.fila-producto-edit');
            const idexpenze = $('#expense_id').val();
            const stockInput = filaActual.find('input[name="stock[]"]');
            const stocktotal = filaActual.find('input[name="stocktotal[]"]');
            const totalprecio = filaActual.find('input[name="total_price[]"]');
            const quantity = filaActual.find('input[name="quantity[]"]');
            const stockanterior = filaActual.find('input[name="stock_anterior[]"]');

            if (productId) {
                // Realizar la consulta AJAX para obtener el stock
                $.ajax({
                    url: "{{ route('consultar.stock') }}",
                    type: "GET",
                    data: {
                        id_product: productId,
                        id_expense: idexpenze
                    },
                    success: function(response) {
                        // Actualizar el campo de stock con el valor recibido
                        stockInput.val(response.stock);
                        stocktotal.val(response.stock);
                        totalprecio.val(response.total_price);
                        quantity.val(response.quantity);
                        stockanterior.val(response.quantity);
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        stockInput.val('');
                        stocktotal.val('');
                        totalprecio.val('');
                        quantity.val('');
                        stockanterior.val('');
                    }
                });
            } else {
                // Si no hay producto seleccionado, limpiar el campo stock
                stockInput.val('');
                stocktotal.val('');
                totalprecio.val('');
                quantity.val('');
                stockanterior.val('');
            }
        });
    </script>

    <!--Crear nuevo formulario editar de productos, eliminar filas, bloquer select selecionados-->
    <script>
        document.getElementById('btn-editar-producto').addEventListener('click', function(e) {
            e.preventDefault();

            const fila = document.createElement('div');
            fila.className = 'row fila-producto-edit mt-2';

            fila.innerHTML = `
                <div class="col-12 col-lg-3 ">
                    <div class="form-group d-flex flex-column">
                        <label>Selecciona un producto</label>
                        <select class="js-example-basic-single edit-select form-select" name="id_product[]">
                             <option value="">Seleciona un producto</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                    
                <div class="col-12 col-lg-3">
                    <div class="form-group">
                        <label>Cantidad</label>
                        <input type="number" class="form-control" name="quantity[]" placeholder="Cantidad">
                    </div>
                </div>
                    
                <div class="col-6 col-lg-2">
                    <div class="form-group">
                         <label>Stock actualizado</label>
                        <input type="number" class="form-control" name="stocktotal[]" placeholder="Cantidad" value="" >
                    </div>
                </div>
                 <div class="col-12  col-lg-2 d-none">
                    <div class="form-group">
                        <label>Stock actual</label>
                        <input type="number" class="form-control stock-input" name="stock[]" placeholder="Stock" value="" readonly>
                    </div>
                </div>
                <div class="col-6  col-lg-2">
                    <div class="form-group">
                        <label>Precio</label>
                        <input type="number" class="form-control" name="total_price[]" placeholder="precio total" step="0.01">
                    </div>
                </div>
                    
                <div class="col-12  col-lg-2 d-flex mb-2 flex-column">
                    <label style="padding-bottom: 2px;">Eliminar</label>
                    <button type="button" class="btn btn-danger btn-eliminar w-100 d-flex justify-content-center">
                        <i class="mdi mdi-delete-forever"></i>
                    </button>
                </div>
        `;

            document.getElementById('edit-productos-container').appendChild(fila);

            // Inicializar select2
            const nuevoSelect = $(fila).find('.js-example-basic-single');
            nuevoSelect.select2({
                dropdownParent: $('#editProductModal')
            });




            // Al cambiar selección, actualizar las demás
            nuevoSelect.on('change', function() {
                actualizarOpcionesDisponibles();
            });

            actualizarOpcionesDisponibles();

        });


        // Función para desactivar los select selecionados
        function actualizarOpcionesDisponibles() {
            let valoresSeleccionados = [];

            // Recolectar todos los valores seleccionados
            $('.js-example-basic-single').each(function() {
                const val = $(this).val();
                if (val) {
                    valoresSeleccionados.push(val);
                }
            });

            // Deshabilitar opciones seleccionadas en otros select
            $('.js-example-basic-single').each(function() {
                const select = $(this);
                select.find('option').each(function() {
                    const option = $(this);
                    if (valoresSeleccionados.includes(option.val()) && option.val() !== select.val()) {
                        option.prop('disabled', true);
                    } else {
                        option.prop('disabled', false);
                    }
                });
            });
        }


        // Eliminar fila
        //se selecionar el div padre
        //Se usa delegación de eventos porque .btn-eliminar se genera dinámicamente.
        document.getElementById('edit-productos-container').addEventListener('click', function(e) {
            //closest('.btn-eliminar') identifica si el clic vino de un botón válido, directo o indirecto.
            if (e.target.closest('.btn-eliminar')) {
                e.preventDefault();
                const fila = e.target.closest('.fila-producto-edit'); //eliminar los div hijos
                fila.remove();
                actualizarOpcionesDisponibles();
            }
        });
    </script>

    <!--editar-->
    <script>
        $(document).ready(function() {
            $("#editProductForm").submit(function(e) {
                e.preventDefault();
                $(".error-message").text("");

                const expenseId = $("#expense_id").val();

                const formData = new FormData(this);

                formData.append("receipt_type", $("#receipt_type").val());
                formData.append("number", $("#number_input").val());
                formData.append("date", $("#date").val());
                formData.append("description", $("#description").val());
                formData.append("payment_type", $("#edit_payment_type").val());
                
                // Usar los nuevos campos de proveedor
                formData.append("id_supplier", $("#edit_supplier_id").val());
                formData.append("supplier_ruc", $("#edit_supplier_ruc_hidden").val() || $("#edit_supplier_ruc").val());

                formData.append("subtotal", $("#subtotal").val());
                formData.append("igv", $("#igv").val());
                formData.append("total", $("#total").val());


                $(".fila-producto-edit").each(function(index) {
                    let id_product = $(this).find('select[name="id_product[]"]').val();
                    let quantity = $(this).find('input[name="quantity[]"]').val();
                    let stockanterior = $(this).find('input[name="stock_anterior[]"]').val();
                    let stock = $(this).find('input[name="stock[]"]').val();
                    let total_price = $(this).find('input[name="total_price[]"]').val();

                    quantity = quantity ? quantity : 0;
                    total_price = total_price ? total_price : 0;
                    stockanterior = stockanterior ? stockanterior : 0;

                    formData.append(`productos[${index}][id_product]`, id_product);
                    formData.append(`productos[${index}][quantity]`, quantity);
                    formData.append(`productos[${index}][stock_anterior]`, stockanterior);
                    formData.append(`productos[${index}][stock]`, stock);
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
                    url: '{{ route('PurchasedProduct.update', '') }}/' + expenseId,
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
                            $('#editProductModal').modal('hide');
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
                                $(`[data-error="error-${key}"]`).text(value[0]);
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
        $(document).on('click', '.deleteControl', function(e) {
            e.preventDefault();
            let form = $(this).closest("form");
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Al eliminar, la cantidad de cada producto se descontara al stock.",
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
                                text: xhr.responseJSON.message ||
                                    "No se pudo eliminar.",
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

    <script>
        $(document).ready(function() {
            function fetchExpenses(url = "{{ route('PurchasedProduct.content') }}") {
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

            window.canDelete = @json($rol && tienePermiso($rol, 'Egresos Productos', 'eliminar'));
            window.canEdit = @json($rol && tienePermiso($rol, 'Egresos Productos', 'editar'));
            window.canReport = @json($rol && tienePermiso($rol, 'Egresos Productos', 'reporte'));

            function renderExpenses(expenses) {
                let html = `<div class="accordion accordion-bordered" id="accordion-2" role="tablist">`;
                (expenses.data || expenses).forEach(function(expense) {


                    // Productos
                    let productosHtml = '';
                    if (expense.receipts?.purchased_products?.length) {
                        expense.receipts.purchased_products.forEach(function(p) {
                            productosHtml += `
                            <div class="row align-items-center mb-4">
                                <div class="col-6 mb-2 mb-md-0">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle p-2 me-3 bg-teal-light">
                                            <i class="mdi mdi-package-variant-closed text-teal"></i>
                                        </div>
                                        <div>
                                            <div class="fw-medium">${p.product?.name ?? '-'}</div>
                                            <div class="small text-muted">ID: ${p.product?.code ?? '-'}</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-3 text-end">
                                    <span class="badge rounded-pill bg-teal-light text-teal">
                                        ${p.quantity} u
                                    </span>
                                </div>
                                <div class="col-3 text-end fw-medium">
                                    ${parseFloat(p.total_price).toFixed(2)}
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
                                <h6 class="mb-3 text-muted">Información Adicional</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted text-dark">Método de pago:</span>
                                            <span class="fw-medium">${expense.receipts?.payment_type ?? '-'}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted text-dark">Fecha de emisión:</span>
                                            <span class="fw-medium">${expense.date ?? '-'}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted text-dark">Tipo:</span>
                                            <span class="fw-medium">${expense.expense_type ?? '-'}</span>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="text-muted text-dark">Descripcion:</span>
                                            <span class="fw-medium" style="text-align: end;">${expense.description ?? '-'}</span>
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
                                    Recibo Registrada el ${expense.date ?? '-'}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex flex-column align-items-md-end">
                                    <div class="d-flex justify-content-between text-muted w-100 w-md-75 mb-1 text-dark">
                                        <span>Subtotal:</span>
                                        <span>${expense.receipts?.subtotal !== undefined ? parseFloat(expense.receipts.subtotal).toFixed(2) : '0.00'}</span>
                                    </div>
                                    <div class="d-flex justify-content-between text-muted w-100 w-md-75 mb-1 text-dark">
                                        <span>Impuestos:</span>
                                        <span>${expense.receipts?.igv !== undefined ? parseFloat(expense.receipts.igv).toFixed(2) : '0.00'}</span>
                                    </div>
                                    <div class="d-flex justify-content-between w-100 w-md-75 mt-2 pt-2 border-top">
                                        <span class="fw-bold">Total:</span>
                                        <span class="fw-bold fs-5 text-teal">$${expense.receipts?.total !== undefined ? parseFloat(expense.receipts.total).toFixed(2) : '0.00'}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`;

                    html += `
                    <div class="card border-0 shadow m-0 rounded-4 overflow-hidden mb-4">
                        <div class="card-header bg-teal text-white m-0 p-4" role="tab" id="heading-${expense.id}">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div class="d-flex align-items-center">
                                    <i class="mdi mdi-file-document me-2 text-dark"></i>
                                    <h5 class="mb-0">
                                        <a data-bs-toggle="collapse" href="#collapse-${expense.id}" aria-expanded="false"
                                        aria-controls="collapse-${expense.id}" class="collapsed text-decoration-none text-dark">
                                        ${expense.receipts?.receipt_type ?? ''} #${expense.receipts?.number ?? ''} &nbsp;&nbsp;&nbsp;&nbsp;
                                        </a>
                                    </h5>
                                </div>
                                <div class="d-flex gap-2">

                                   

                                    ${window.canEdit ? `<button type="button" class="btn btn-sm btn-info editControlButton" data-id="${expense.id}" style="height: 35px;">
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>` : ''}

                                    ${window.canDelete ?
                                     `<form action="{{ route('PurchasedProduct.destroy', '') }}/${expense.id}" method="POST" class="deletePurchasedForm" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-sm btn-danger deleteControl">
                                                        <i class="mdi mdi-delete"></i>
                                                    </button>
                                                </form>` : ''
                                    }

                                </div>
                            </div>
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <span class="badge rounded-pill badge-teal fs-13">
                                    <i class="mdi mdi-calendar me-1"></i>
                                    ${expense.date}
                                </span>
                                <span class="badge rounded-pill badge-teal fs-13">
                                    <i class="mdi mdi-package-variant-closed me-1"></i>
                                    ${(expense.receipts?.purchased_products?.length ?? 0)} productos
                                </span>
                                <span class="badge rounded-pill badge-teal fs-13">
                                    <i class="mdi mdi-tag me-1"></i>
                                    ${(expense.receipts?.suppliers?.razon_social ?? 'Sin proveedor')}
                                </span>
                            </div>
                        </div>
                        <div class="table-responsive" style="overflow-x: auto;">
                            <div style="min-width: 600px;">
                                <div id="collapse-${expense.id}" class="collapse" role="tabpanel"
                                    aria-labelledby="heading-${expense.id}" data-bs-parent="#accordion-2">
                                    <div class="card-body p-4">
                                        <div class="row fw-medium text-muted  mb-3 px-1">
                                            <div class="col-6 text-dark">Producto</div>
                                            <div class="col-3 text-end text-dark">Cantidad</div>
                                            <div class="col-3 text-end text-dark">Subtotal</div>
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
                html += `</div>`;
                $('#expenses-list').html(html);
            }

            // Renderiza la paginación
            function renderPagination(expenses) {
                let html = '';

                // Mostrar el texto "Showing x to y of z results"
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
                            html +=
                                `<li class="page-item disabled"><span class="page-link">${link.label}</span></li>`;
                        }
                    });
                    html += `</ul>`;
                }
                $('#pagination-container').html(html);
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
                    if (!ruc || ruc.length < 11 || isNaN(ruc)) {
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

                        // Cierra el modal
                        $('#modalCreateSupplier').modal('hide');
                        // Limpia el formulario
                        $('#createSupplierForm')[0].reset();

                        // Actualiza el select de proveedores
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

                if (!ruc) {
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

        // Funciones de exportación
        function exportToExcel() {
            // Recopilar datos de los recibos mostrados
            const data = [];
            data.push(['Fecha', 'Tipo Recibo', 'Número', 'Proveedor', 'Producto', 'Cantidad', 'P. Unitario', 'Subtotal',
                'Total Recibo'
            ]);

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
                const receiptNumber = receiptParts[1] ? receiptParts[1].trim() : '';

                // Obtener total del recibo del footer
                const footer = card.querySelector('.card-footer');
                const totalElement = footer ? footer.querySelector('.fw-bold.fs-5.text-teal') : null;
                const total = totalElement ? totalElement.textContent.replace('$', '').trim() : '';

                // Obtener productos del recibo
                const cardBody = card.querySelector('.card-body');
                if (cardBody) {
                    const productRows = cardBody.querySelectorAll('.row.align-items-center.mb-4');
                    productRows.forEach(function(row) {
                        const productNameElement = row.querySelector('.fw-medium');
                        const productName = productNameElement ? productNameElement.textContent.trim() : '';

                        const quantityElement = row.querySelector('.badge.rounded-pill.bg-teal-light');
                        const quantity = quantityElement ? quantityElement.textContent.replace(/[^\d]/g, '')
                            .trim() : '';

                        const subtotalElement = row.querySelector('.col-3.text-end.fw-medium');
                        const subtotal = subtotalElement ? subtotalElement.textContent.trim() : '';

                        if (productName && quantity) {
                            data.push([date, receiptType, receiptNumber, supplier, productName, quantity,
                                '', subtotal, total
                            ]);
                        }
                    });
                }
            });

            // Crear workbook
            const ws = XLSX.utils.aoa_to_sheet(data);
            const wscols = [{
                    wch: 12
                }, // Fecha
                {
                    wch: 15
                }, // Tipo Recibo
                {
                    wch: 15
                }, // Número
                {
                    wch: 25
                }, // Proveedor
                {
                    wch: 30
                }, // Producto
                {
                    wch: 10
                }, // Cantidad
                {
                    wch: 12
                }, // P. Unitario
                {
                    wch: 12
                }, // Subtotal
                {
                    wch: 12
                } // Total Recibo
            ];
            ws['!cols'] = wscols;

            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Compra Productos");

            // Generar nombre de archivo con filtros aplicados
            let filename = 'compra_productos_';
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
            rows.push(['Fecha', 'Tipo Recibo', 'Número', 'Proveedor', 'Producto', 'Cantidad', 'P. Unitario', 'Subtotal',
                'Total Recibo'
            ]);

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
                const receiptNumber = receiptParts[1] ? receiptParts[1].trim() : '';

                // Obtener total del recibo del footer
                const footer = card.querySelector('.card-footer');
                const totalElement = footer ? footer.querySelector('.fw-bold.fs-5.text-teal') : null;
                const total = totalElement ? totalElement.textContent.replace('$', '').trim() : '';

                // Obtener productos del recibo
                const cardBody = card.querySelector('.card-body');
                if (cardBody) {
                    const productRows = cardBody.querySelectorAll('.row.align-items-center.mb-4');
                    productRows.forEach(function(row) {
                        const productNameElement = row.querySelector('.fw-medium');
                        const productName = productNameElement ? productNameElement.textContent.trim() : '';

                        const quantityElement = row.querySelector('.badge.rounded-pill.bg-teal-light');
                        const quantity = quantityElement ? quantityElement.textContent.replace(/[^\d]/g, '')
                            .trim() : '';

                        const subtotalElement = row.querySelector('.col-3.text-end.fw-medium');
                        const subtotal = subtotalElement ? subtotalElement.textContent.trim() : '';

                        if (productName && quantity) {
                            rows.push([`"${date}"`, `"${receiptType}"`, `"${receiptNumber}"`,
                                `"${supplier}"`, `"${productName}"`, `"${quantity}"`, '""',
                                `"${subtotal}"`, `"${total}"`
                            ]);
                        }
                    });
                }
            });

            // Convertir a CSV
            const csvContent = rows.map(row => row.join(',')).join('\n');

            // Crear blob y descargar
            const blob = new Blob(['\ufeff' + csvContent], {
                type: 'text/csv;charset=utf-8;'
            });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);

            // Generar nombre de archivo con filtros aplicados
            let filename = 'compra_productos_';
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
            let url = "{{ route('purchased-products.export.pdf') }}";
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
                link.download = 'compra_productos_captura_' + new Date().toISOString().slice(0, 10) + '.png';
                link.href = canvas.toDataURL();
                link.click();
            }).catch(function(error) {
                console.error('Error al capturar la pantalla:', error);
                alert('Error al generar la captura de pantalla');
            });
        }
    </script>



    <!--abrir modal product-->
    <script>
        $(document).ready(function() {
            $('#btn-registrar-producto').on('click', function() {
                // Asegura que el modal se abra con backdrop estático y sin cerrar otros modales
                
                var modal = new bootstrap.Modal(document.getElementById('exampleModal-3'), {
                    backdrop: 'static',
                    keyboard: false
                });
                // Ajusta el z-index para que esté encima de otros modales
                $('#exampleModal-3').css('z-index', 2000);
                modal.show();
            });
        });
    </script>

    {{-- crear codigo nuevo para producto cuandos e abra el modal --}}
    <script>
        $('#exampleModal-2').on('show.bs.modal', function() {
            // Clear all product input fields in the modal
            $('#createProductosForm').trigger('reset');
            $('.error-message').text('');
            // Always fetch a new product code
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
            $("#createProductosForm").submit(function(e) {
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
                    // ...existing code...
                    success: function(response) {
                        var modal = bootstrap.Modal.getInstance(document.getElementById(
                            'exampleModal-3'));
                        if (modal) modal.hide();

                        Swal.fire({
                            icon: 'success',
                            title: 'Éxito',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // Solo agrega el nuevo producto como opción seleccionada
                        const fila = document.createElement('div');
                        fila.className = 'row fila-producto mt-2';

                        let options = `<option value="">Seleciona un producto</option>`;
                        if (response.product) {
                            options +=
                                `<option value="${response.product.id}" selected>${response.product.name}</option>`;
                        }

                        fila.innerHTML = `
                            <div class="col-12 col-lg-3 ">
                                <div class="form-group d-flex flex-column">
                                    <label>Selecciona un producto</label>
                                    <select class="js-example-basic-single select-producto form-select" name="id_product[]">
                                        ${options}
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-lg-3">
                                <div class="form-group">
                                    <label>Cantidad</label>
                                    <input type="number" class="form-control" name="quantity[]" placeholder="Cantidad">
                                </div>
                            </div>
                            <div class="col-6  col-lg-3">
                                <div class="form-group">
                                    <label>Stock</label>
                                    <input type="number" class="form-control stock-input" name="stock[]" placeholder="Stock" readonly>
                                </div>
                            </div>
                            <div class="col-6  col-lg-2">
                                <div class="form-group">
                                    <label>Precio</label>
                                    <input type="number" class="form-control" name="total_price[]" placeholder="precio total" step="0.01">
                                </div>
                            </div>
                            <div class="col-12  col-lg-1 d-flex mb-2 flex-column">
                                <label style="padding-bottom: 2px;">Eliminar</label>
                                <button type="button" class="btn btn-danger btn-eliminar w-100 d-flex justify-content-center">
                                    <i class="mdi mdi-delete-forever"></i>
                                </button>
                            </div>
                        `;

                        document.getElementById('productos-container').appendChild(fila);

                        // Inicializar select2 en el nuevo select
                        $(fila).find('.js-example-basic-single').select2({
                            dropdownParent: $('#exampleModal-2')
                        });

                        // Selecciona el producto recién creado
                        if (response.product) {
                            $(fila).find('select[name="id_product[]"]').val(response.product.id)
                                .trigger('change');
                        }
                    },
                    // ...existing code...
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
@endsection
