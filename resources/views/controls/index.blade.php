@extends('include.template')
@php
    $rol = Auth::user()->rol ?? null;
@endphp
@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-info text-white me-2">
                <i class="mdi mdi-package-variant"></i>
            </span> Lista de Consumo de Productos
        </h3>
        <nav aria-label="breadcrumb" class="d-flex align-items-center gap-2">


            @if ($rol && tienePermiso($rol, 'Control de Insumos', 'registrar'))
                <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                    data-bs-target="#exampleModal-2">Registro<i class="mdi mdi-play-circle ms-1"></i></button>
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

        <div class="card" bis_skin_checked="1">
            <div class="card-body" bis_skin_checked="1" style="padding: 20px 5px 20px 5px;">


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

                <!-- Botones de Exportación -->
                <div class="d-flex justify-content-end mb-3">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-success btn-sm" onclick="exportControlsToExcel()">
                            <i class="mdi mdi-file-excel"></i> Excel
                        </button>
                        <button type="button" class="btn btn-info btn-sm" onclick="exportControlsToCSV()">
                            <i class="mdi mdi-file-delimited"></i> CSV
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" onclick="exportControlsToPDF()">
                            <i class="mdi mdi-file-pdf"></i> PDF
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="captureControlsTable()">
                            <i class="mdi mdi-camera"></i> Captura
                        </button>
                    </div>
                </div>

               


                <ul class="nav nav-pills nav-pills-success" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" href="#pills-home"
                            role="tab" aria-controls="pills-home" aria-selected="true" tabindex="-1">Vista
                            Acordeon</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" href="#pills-profile"
                            role="tab" aria-controls="pills-profile" aria-selected="false" tabindex="-1">Vista
                            Calendario</a>
                    </li>

                </ul>

                <div class="tab-content" id="pills-tabContent" bis_skin_checked="1"
                    style="padding: 0px !important;border:0px;">
                    <div class="tab-pane fade active show" id="pills-home" role="tabpanel"
                        aria-labelledby="pills-home-tab" bis_skin_checked="1">
                        <div class="media" bis_skin_checked="1">

                            <div class="media-body w-100" bis_skin_checked="1">
                                <div class="mt-4" bis_skin_checked="1">
                                    <div class="accordion accordion-bordered mt-4" id="accordion-2" role="tablist"
                                        style="border: 1px solid #ebedf2;">
                                        @foreach ($controls as $control)
                                            <div class="card">
                                                <div class="card-header" role="tab" id="heading-{{ $control->id }}">
                                                    <h6 class="mb-0">
                                                        <a data-bs-toggle="collapse" href="#collapse-{{ $control->id }}"
                                                            aria-expanded="false"
                                                            aria-controls="collapse-{{ $control->id }}"
                                                            class="collapsed">
                                                            <span
                                                                class="date-{{ $control->id }}">{{ $control->date }}</span>
                                                            - {{ $control->inputs->count() }} productos

                                                        </a>
                                                        <div class="mt-2"
                                                            style="display: flex; gap: 10px;align-items: flex-start;">
                                                            @if ($rol && tienePermiso($rol, 'Control de Insumos', 'eliminar'))
                                                                <form
                                                                    action="{{ route('Controls.destroy', $control->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        class="btn btn-danger p-2 deleteControl">
                                                                        <i class="mdi mdi-delete-forever"></i>
                                                                    </button>
                                                                </form>
                                                            @endif
                                                            @if ($rol && tienePermiso($rol, 'Control de Insumos', 'editar'))
                                                                <button type="button"
                                                                    class="btn btn-info p-2 editControlButton"
                                                                    data-id="{{ $control->id }}">
                                                                    <i class="mdi mdi-grease-pencil"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </h6>
                                                </div>
                                                <div id="collapse-{{ $control->id }}" class="collapse" role="tabpanel"
                                                    aria-labelledby="heading-{{ $control->id }}"
                                                    data-bs-parent="#accordion-2">
                                                    <div class="card-body">
                                                        <div class="row g-3">
                                                            @foreach ($control->inputs as $input)
                                                                <div class="col-md-6">
                                                                    <div
                                                                        class="bg-light rounded p-3 d-flex justify-content-between align-items-center">
                                                                        <div>
                                                                            <strong>{{ $input->product?->name ?? 'sin nombre' }}</strong><br>
                                                                            <small class="text-muted">ID:
                                                                                {{ $input->product?->code ?? 'sin codigo' }}</small>
                                                                        </div>
                                                                        <div class="text-end">
                                                                            <h5 class="mb-0">{{ $input->amount }}</h5>
                                                                            <small class="text-muted">unidades</small>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab"
                        bis_skin_checked="1">
                        <div class="media" bis_skin_checked="1">
                            <div class="media-body" bis_skin_checked="1" style="width: 100%;">

                                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mt-4">

                                    @foreach ($controls as $control)
                                        <div class="col">
                                            <div class="card h-100 shadow-sm">
                                                <div class="card-header bg-light">
                                                    <!-- Fecha como encabezado -->
                                                    <p class="text-muted text-center mb-0 small"
                                                        id="day-{{ $control->id }}">{{ $control->date }}</p>
                                                    <h2 class="text-center mb-0" id="date-{{ $control->id }}">
                                                        {{ $control->date }}</h2>
                                                    <p class="text-muted text-center mb-0 small"
                                                        id="month-{{ $control->id }}">{{ $control->date }}</p>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="overflow-auto" style="max-height: 300px;">
                                                        <ul class="list-group list-group-flush">
                                                            <!-- Bucle para los productos -->
                                                            @foreach ($control->inputs as $input)
                                                                <li
                                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                                    <span
                                                                        class="">{{ $input->product?->name ?? 'sin nombre' }}</span>
                                                                    <span>{{ $input->amount }}</span>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="m-2"
                                                    style="display: flex; gap: 10px;align-items: flex-start;justify-content: center;">
                                                    @if ($rol && tienePermiso($rol, 'Control de Insumos', 'eliminar'))
                                                        <form action="{{ route('Controls.destroy', $control->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button"
                                                                class="btn btn-danger p-2 deleteControl">
                                                                Eliminar
                                                            </button>
                                                        </form>
                                                    @endif
                                                    @if ($rol && tienePermiso($rol, 'Control de Insumos', 'editar'))
                                                        <button type="button" class="btn btn-info p-2 editControlButton"
                                                            data-id="{{ $control->id }}">
                                                            Editar
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach





                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="card-body" id="pagination-container">
                        {{ $controls->links('pagination::bootstrap-5') }}
                    </div>
                </div>

            </div>
        </div>
    </div>


    @include('controls.create')
    @extends('controls.edit')
    @extends('controls.tutoriales')
@endsection

@section('script')
    <!-- JavaScript para formatear las fechas calendario-->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Recorre todos los elementos con fechas
            document.querySelectorAll('[id^="day-"], [id^="date-"], [id^="month-"]').forEach(function(element) {
                // Extrae la fecha del contenido de texto
                const dateString = element.innerText.trim();
                const date = new Date(dateString + "T00:00:00Z"); // Ajuste para evitar desfase

                // Formatea la fecha según el tipo de elemento
                if (element.id.startsWith('day-')) {
                    element.innerText = date.toLocaleDateString('es-ES', {
                        weekday: 'long'
                    });
                } else if (element.id.startsWith('date-')) {
                    element.innerText = date.getUTCDate(); // UTC para mayor precisión
                } else if (element.id.startsWith('month-')) {
                    element.innerText = date.toLocaleDateString('es-ES', {
                        month: 'long',
                        year: 'numeric'
                    });
                }
            });
        });
    </script>

    <!-- JavaScript para formatear las fechas acordion-->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[class^="date-"]').forEach(function(element) {
                const dateString = element.innerText.trim(); // ejemplo: "2025-05-02"
                const [year, month, day] = dateString.split('-').map(Number); // dividir en orden correcto

                if (!day || !month || !year) return;

                const date = new Date(year, month - 1, day);

                if (isNaN(date.getTime())) return;

                const options = {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                };
                element.innerText = date.toLocaleDateString('es-ES', options);
            });
        });
    </script>

    <!-- select2 -->
    <script>
        $('.js-example-basic-single').select2({
            dropdownParent: $('#exampleModal-2')
        });
    </script>

    <!-- crear nuevas filas , bloqueado algunos option-->
    <script>
        // Función para actualizar las opciones seleccionadas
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

        document.getElementById('btn-agregar-producto').addEventListener('click', function(e) {
            e.preventDefault();

            const fila = document.createElement('div');
            fila.className = 'row fila-producto';

            fila.innerHTML = `
            <div class="col-12 col-md-4">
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

            <div class="col-6 col-md-3">
                <div class="form-group">
                    <label>Cantidad</label>
                    <input type="number" class="form-control" name="amount[]" placeholder="Cantidad">
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" class="form-control stock-input" name="stock[]" placeholder="Stock" readonly>
                </div>
            </div>
             <div class="col-12  col-lg-2 d-none">
                        <div class="form-group">
                            <label>Stock actual</label>
                            <input type="number" class="form-control stock_anterior" name="stock_anterior[]" placeholder="Stock"  readonly>
                        </div>
                </div>

            <div class="col-12 col-md-2 d-flex mb-2 flex-column">
                <label style="padding-bottom: 2px;">Eliminar</label>
                <button type="button" class="btn btn-danger btn-eliminar w-100">
                    <i class="mdi mdi-delete-forever"></i>
                </button>
            </div>
        `;

            const filaDetalles = document.createElement('div');
            filaDetalles.className = 'row fila-detalles mb-2';
            filaDetalles.innerHTML = `
                <div class="col-12">
                    <div class="detalle-producto"></div>
                </div>
            `;

            const contenedor = document.getElementById('productos-container');
            contenedor.appendChild(fila);
            contenedor.appendChild(filaDetalles);

            const nuevoSelect = $(fila).find('.js-example-basic-single');

            // Evento para validar la cantidad
            $(fila).find('input[name="amount[]"]').on('input', function() {
                const cantidad = parseInt(this.value) || 0;
                const filaActual = $(this).closest('.fila-producto');
                const stockInput = filaActual.find('.stock-input');
                const stock = parseInt(stockInput.val()) || 0;
                const stockanterior = parseInt(filaActual.find('.stock_anterior').val()) || 0;

                if (cantidad > stockanterior) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Cantidad excedida',
                        text: 'La cantidad ingresada supera el stock disponible.',
                    });
                    this.value = '';
                    stockInput.val(stockanterior);
                }
            });


            // Inicializar select2
            nuevoSelect.select2({
                dropdownParent: $('#exampleModal-2')
            });

            // Al cambiar selección, actualizar las demás
            nuevoSelect.on('change', function() {
                actualizarOpcionesDisponibles();
            });

            // Ejecutar actualización por si hay valores previos
            actualizarOpcionesDisponibles();
        });

        // Eliminar fila
        document.getElementById('productos-container').addEventListener('click', function(e) {
            if (e.target.closest('.btn-eliminar')) {
                e.preventDefault();
                const fila = e.target.closest('.fila-producto');
                // Elimina la fila de detalles que está justo después
                const filaDetalles = fila.nextElementSibling;
                if (filaDetalles && filaDetalles.classList.contains('fila-detalles')) {
                    filaDetalles.remove();
                }
                fila.remove();
                actualizarOpcionesDisponibles();
            }
        });
    </script>

    <!--sumar el stock actual-->
    <script>
        // Sumar stock con cantidad
        $(document).on('input', 'input[name="amount[]"]', function() {
            const quantity = parseFloat(this.value) || 0;
            const $row = $(this).closest('.fila-producto');

            const stock = parseFloat($row.find('input[name="stock[]"]').val()) || 0;
            const stockanterior = parseFloat($row.find('input[name="stock_anterior[]"]').val()) || 0;

            const total = stockanterior - quantity;

            $row.find('input[name="stock[]"]').val(total.toFixed(2));
        });
    </script>

    <!--sumar el stock actual editar-->
    <script>
        // Sumar stock con cantidad
        $(document).on('input', 'input[name="amount[]"]', function() {
            const quantity = parseFloat(this.value) || 0;
            const $row = $(this).closest('.fila-producto-edit');

            const stock = parseFloat($row.find('input[name="stock[]"]').val()) || 0;
            const amountanterior = parseFloat($row.find('input[name="amountanterior[]"]').val()) || 0;


            const total = stock - quantity;

            $row.find('input[name="stockcantidad[]"]').val(total.toFixed(2));
        });
    </script>

    <!-- consultando el stock -->
    <script>
        $(document).on('change', '.select-producto', function() {
            const productId = $(this).val();
            const filaActual = $(this).closest('.fila-producto');
            const stockInput = filaActual.find('input[name="stock[]"]');
            const stockanterior = filaActual.find('input[name="stock_anterior[]"]');

            // Buscar la fila-detalles siguiente a la fila-producto
            const filaDetalles = filaActual.next('.fila-detalles');
            const detalleDiv = filaDetalles.find('.detalle-producto');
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
                        stockanterior.val(response.stock);
                        detalleDiv.html(`
                    <span class="detalle-span badge bg-info me-2"> Ultima Compra</span>
                    <span class="detalle-span badge bg-success me-2">Cantidad: ${response.dato.quantity}</span>
                    <span class="detalle-span badge bg-primary me-2 ">Precio: S/ ${response.dato.total_price}</span>
                    <span class="detalle-span badge bg-danger">Fecha: ${response.dato.date}</span>
                `);

                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        stockInput.val('');
                        stockanterior.val('');
                        detalleDiv.html('');
                    }
                });
            } else {
                // Si no hay producto seleccionado, limpiar el campo stock
                stockInput.val('');
                stockanterior.val('');
                detalleDiv.html('');
            }
        });
    </script>

    <!-- registrando el insumo -->
    <script>
        $(document).ready(function() {
            $("#createProductForm").submit(function(e) {
                e.preventDefault();
                $(".error-message").text("");

                const formData = new FormData();
                formData.append("date", $("#date").val());
                formData.append("_token", "{{ csrf_token() }}");

                $(".fila-producto").each(function(index) {
                    let id_product = $(this).find('select[name="id_product[]"]').val();
                    let amount = $(this).find('input[name="amount[]"]').val();

                    if (id_product && amount) {
                        formData.append(`productos[${index}][id_product]`, id_product);
                        formData.append(`productos[${index}][amount]`, amount);
                    }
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
                    url: "{{ route('Controls.store') }}",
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
            });
        });
    </script>

    <!--mostrar datos para editar-->
    <script>
        $(document).on('click', '.editControlButton', function() {

            var controlId = $(this).data('id');
            $.ajax({
                url: '{{ route('Controls.show', '') }}/' +
                    controlId, // Asegúrate de que la ruta sea correcta
                type: "GET",
                success: function(response) {
                    // Cargar los datos del control en el modal
                    $('#edit-date').val(response.date);
                    $('#control_id').val(response.id);

                    // Limpiar el contenedor de productos
                    $('#edit-productos-container').empty();

                    // Cargar los productos del control
                    // Cargar los productos del control
                    response.inputs.forEach(function(input, index) {
                        const fila = `
                            <div class="row fila-producto-edit">
                                <div class="col-12 col-md-4">
                                    <div class="form-group d-flex flex-column">
                                        <label>Selecciona un producto</label>
                                         <select class="js-example-basic-single edit-select form-select" name="id_product[]" >
                                            <option value="${input.product.id}" selected>${input.product.name}</option>
                                             @foreach ($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="form-group">
                                        <label>Cantidad</label>
                                        <input type="number" class="form-control amount-input" name="amount[]" value="${input.amount}">
                                        <input type="hidden" class="form-control amount-input" name="amountanterior[]" value="${input.amount}">
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="form-group">
                                        <label>Stock mas cantidad</label>
                                        <input type="number" class="form-control stock-antiguo" name="stockcantidad[]" value="${Number(input.product.stock.stock)}" readonly>
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 d-none">
                                    <div class="form-group">
                                        <label>Stock</label>
                                        <input type="number" class="form-control stock-edit" name="stock[]" value="${Number(input.product.stock.stock) + Number(input.amount)}" readonly>
                                    </div>
                                </div>
                                 <div class="col-12 col-md-2 d-flex mb-2 flex-column">
                                    <label style="padding-bottom: 2px;">Eliminar</label>
                                    <button type="button" class="btn btn-danger btn-eliminar w-100">
                                        <i class="mdi mdi-delete-forever"></i>
                                    </button>
                                </div>
                                
                            </div>
                        `;


                        const $fila = $(fila);
                        $('#edit-productos-container').append($fila);

                        // Evento para validar la cantidad en cada fila cargada
                        $fila.find('input[name="amount[]"]').on('input',
                            function() {
                                const cantidad = parseInt(this.value) || 0;
                                const filaActual = $(this).closest(
                                    '.fila-producto-edit');
                                const stock = parseInt(filaActual.find(
                                    '.stock-antiguo').val()) || 0;

                                if (cantidad > stock) {
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Cantidad excedida',
                                        text: 'La cantidad ingresada supera el stock disponible.',
                                    });
                                    this.value = '';
                                }
                            });

                        // $('input[name="amount[]"]').on('input', function() {
                        //     if ($(this).val() === '') {
                        //         $(this).val(0);
                        //     }
                        // });
                    });



                    // Inicializar select2 y actualizar opciones disponibles
                    $('.js-example-basic-single').select2({
                        dropdownParent: $('#editProductModal')
                    });
                    actualizarOpcionesDisponibles();

                    // Mostrar el modal
                    $('#editProductModal').modal('show');
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        });



        // Eliminar fila
        document.getElementById('edit-productos-container').addEventListener('click', function(e) {
            if (e.target.closest('.btn-eliminar')) {
                e.preventDefault();
                const fila = e.target.closest('.fila-producto-edit');
                fila.remove();
                actualizarOpcionesDisponibles();
            }
        });

        // Evento para validar la cantidad



        document.getElementById('btn-agregar-producto-edit').addEventListener('click', function(e) {
            e.preventDefault();

            const fila = document.createElement('div');
            fila.className = 'row fila-producto-edit';

            fila.innerHTML = `
             <div class="col-12 col-md-4">
                 <div class="form-group d-flex flex-column">
                     <label>Selecciona un producto</label>
                      <select class="js-example-basic-single edit-select form-select" name="id_product[]" >
                         <option value="">Selecione un producto</option>
                          @foreach ($products as $product)
                             <option value="{{ $product->id }}">{{ $product->name }}</option>
                         @endforeach
                     </select>
                 </div>
            </div>
            <div class="col-6 col-md-3">
                 <div class="form-group">
                     <label>Cantidad</label>
                    <input type="number" class="form-control amount-input" name="amount[]" value="">
                        <input type="hidden" class="form-control amount-input" name="amountanterior[]" value="">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="form-group">
                    <label>Stock mas cantidad</label>
                    <input type="number" class="form-control stock-antiguo" name="stockcantidad[]" value="" readonly>
                </div>
            </div>
            <div class="col-12 col-md-2 d-none">
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" class="form-control stock-edit" name="stock[]" value="" readonly>
                </div>
            </div>
             <div class="col-12 col-md-2 d-flex mb-2 flex-column">
                <label style="padding-bottom: 2px;">Eliminar</label>
                <button type="button" class="btn btn-danger btn-eliminar w-100">
                    <i class="mdi mdi-delete-forever"></i>
                </button>
            </div>
        `;

            document.getElementById('edit-productos-container').appendChild(fila);

            const nuevoSelect = $(fila).find('.js-example-basic-single');

            // Evento para validar la cantidad
            $(fila).find('input[name="amount[]"]').on('input', function() {
                console.log("entro");
                const cantidad = parseInt(this.value) || 0;
                const filaActual = $(this).closest('.fila-producto-edit');
                const stock = parseInt(filaActual.find('.stock-edit').val()) || 0;

                if (cantidad > stock) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Cantidad excedida',
                        text: 'La cantidad ingresada supera el stock disponible.',
                    });
                    this.value = '';
                }
            });

            // Inicializar select2
            nuevoSelect.select2({
                dropdownParent: $('#editProductModal')
            });


            // Al cambiar selección, actualizar las demás
            nuevoSelect.on('change', function() {
                actualizarOpcionesDisponibles();
            });



            // Ejecutar actualización por si hay valores previos
            actualizarOpcionesDisponibles();
        });
    </script>

    <!-- consultando el stock edit -->
    <script>
        $(document).on('change', '.edit-select', function() {
            const productId = $(this).val();
            const filaActual = $(this).closest('.fila-producto-edit');
            const controlid = $('#control_id').val();
            const stockInput = filaActual.find('input[name="stock[]"]');
            const stockanterior = filaActual.find('input[name="stockcantidad[]"]');
            const amountanterior = filaActual.find('input[name="amountanterior[]"]');
            const amount = filaActual.find('input[name="amount[]"]');


            if (productId) {
                // Realizar la consulta AJAX para obtener el stock
                $.ajax({
                    url: "{{ route('consultar.stock') }}",
                    type: "GET",
                    data: {
                        id_product: productId,
                        id_control: controlid
                    },
                    success: function(response) {
                        // Actualizar el campo de stock con el valor recibido
                        stockInput.val(parseFloat(response.stock) + parseFloat(response.quantity));
                        stockanterior.val(response.stock);
                        amountanterior.val(response.quantity);
                        amount.val(response.quantity);
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        stockInput.val('');
                        stockanterior.val('');
                        amountanterior.val('');
                        amount.val('');

                    }
                });
            } else {
                // Si no hay producto seleccionado, limpiar el campo stock
                stockInput.val('');
                stockanterior.val('');
                amountanterior.val('');
                amount.val('');

            }
        });
    </script>

    <!-- editar -->
    <script>
        $(document).ready(function() {
            $("#editProductForm").submit(function(e) {
                e.preventDefault();
                $(".error-message").text("");

                const controlId = $("#control_id").val();
                //para capturar el token y patch
                const formData = new FormData(this);

                formData.append("date", $("#edit-date").val());

                $(".fila-producto-edit").each(function(index) {
                    let id_product = $(this).find('select[name="id_product[]"]').val();
                    let amount = $(this).find('input[name="amount[]"]').val();
                    let stocktotal = $(this).find('input[name="stock[]"]').val();
                    stocktotal = stocktotal ? stocktotal : 0;
                    amount = amount ? amount : 0;

                    formData.append(`productos[${index}][id_product]`, id_product);
                    formData.append(`productos[${index}][amount]`, amount);
                    formData.append(`productos[${index}][stocktotal]`, stocktotal);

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
                    url: '{{ route('Control.update', '') }}/' + controlId,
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
                            //mostralos errores de validacion en el div 
                            if (errors.date) {
                                $('#error-edit-date').text(errors.date[0]);
                            }

                            // Recorrer todos los errores y concatenarlos en una cadena
                            for (const key in errors) {
                                if (errors.hasOwnProperty(key)) {
                                    errors[key].forEach(function(message) {
                                        errorMessages += `• ${message}\n`;
                                    });
                                }
                            }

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
        // Delegamos el click sobre cualquier elemento con clase .deleteControl
        $(document).on('click', '.deleteControl', function(e) {
            e.preventDefault(); // Evita que el formulario se envíe automáticamente

            let form = $(this).closest("form"); // Buscamos el <form> padre

            Swal.fire({
                title: "¿Estás seguro?",
                text: "Al eliminar, la cantidad de cada producto se agregará al stock.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: "#6c757d",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    // Muestra un “loading” mientras llega la respuesta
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
                        url: form.attr('action'), // La ruta dinámica que generó Blade + JS
                        type: "POST",
                        data: form.serialize(), // Incluye _token y _method=DELETE
                        success: function(response) {
                            Swal.fire({
                                title: 'Eliminado',
                                text: response.message ||
                                    'Registro eliminado exitosamente.',
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                // Puedes recargar la página o eliminar visualmente la fila/card:
                                location.reload();
                            });
                        },
                        error: function(xhr) {
                            Swal.fire({
                                title: "Error " + xhr.status + " - " + xhr.statusText,
                                text: xhr.responseJSON?.message ||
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

    <!-- listar,buscar,filtrar y paginacion -->
    <script>
        $(document).ready(function() {
            function fetchControls() {
                let perPage = $('#datatable-length').val();
                let fechaInicio = $('#fecha-inicio').val();
                let fechaFin = $('#fecha-fin').val();
                let search = $('#search-input').val();


                // Validación de fechas
                if (fechaInicio && fechaFin && fechaInicio > fechaFin) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Fechas incorrectas',
                        text: 'La fecha de inicio no puede ser mayor que la fecha final.'
                    });
                    return;
                }

                $.ajax({
                    url: "{{ route('Controls.content') }}",
                    data: {
                        per_page: perPage,
                        fecha_inicio: fechaInicio,
                        fecha_fin: fechaFin,
                        search: search
                    },

                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        renderTabContent(response.controls);
                        renderPagination(response.controls);
                    }
                });
            }

            $('#datatable-length').on('change', fetchControls);
            $('#fecha-inicio, #fecha-fin').on('change', fetchControls);
            $('#search-input').on('input', fetchControls);
        });

        $(document).on('click', '.pagination-link', function(e) {
            e.preventDefault();
            let url = $(this).attr('href');
            let perPage = $('#datatable-length').val();
            $.ajax({
                url: url,
                data: {
                    per_page: perPage
                },
                type: "GET",
                dataType: "json",
                success: function(response) {
                    renderTabContent(response.controls);
                    renderPagination(response.controls);
                }
            });
        });

        window.canDelete = @json($rol && tienePermiso($rol, 'Control de Insumos', 'eliminar'));
        window.canEdit = @json($rol && tienePermiso($rol, 'Control de Insumos', 'editar'));
        //listar
        function renderTabContent(controls) {
            let htmlAcordeon =
                `<div class="accordion accordion-bordered mt-4" id="accordion-2" role="tablist" style="border: 1px solid #ebedf2;">`;
            (controls.data || controls).forEach(function(control) {
                // Verificar permiso para eliminar
                let botonesHTML = '';


                if (window.canDelete) {
                    botonesHTML += `
                        <form action="{{ route('Controls.destroy', '') }}/${control.id}" method="POST" class="d-inline deleteControlForm">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="btn btn-danger p-2 deleteControl"
                                        data-id="${control.id}">
                                    <i class="mdi mdi-delete-forever"></i>
                                </button>
                            </form>
                    `;
                }

                // Verificar permiso para editar  
                if (window.canEdit) {
                    botonesHTML += `
                        <button type="button" class="btn btn-info p-2 editControlButton" data-id="${control.id}">
                                <i class="mdi mdi-grease-pencil"></i>
                            </button>
                    `;
                }


                htmlAcordeon += `
            <div class="card">
                <div class="card-header" role="tab" id="heading-${control.id}">
                    <h6 class="mb-0">
                        <a data-bs-toggle="collapse" href="#collapse-${control.id}" aria-expanded="false" aria-controls="collapse-${control.id}" class="collapsed">
                            <span class="date-${control.id}">${control.date}</span> - ${control.inputs.length} productos
                        </a>
                        <div class="mt-2" style="display: flex; gap: 10px;align-items: flex-start;">
                            ${botonesHTML}
                        </div>
                    </h6>
                </div>
                <div id="collapse-${control.id}" class="collapse" role="tabpanel" aria-labelledby="heading-${control.id}" data-bs-parent="#accordion-2">
                    <div class="card-body">
                        <div class="row g-3">
            `;
                control.inputs.forEach(function(input) {
                    htmlAcordeon += `
                <div class="col-md-6">
                    <div class="bg-light rounded p-3 d-flex justify-content-between align-items-center">
                        <div>
                            <strong>${input.product.name}</strong><br>
                            <small class="text-muted">ID: ${input.product.code}</small>
                        </div>
                        <div class="text-end">
                            <h5 class="mb-0">${input.amount}</h5>
                            <small class="text-muted">unidades</small>
                        </div>
                    </div>
                </div>
                `;
                });
                htmlAcordeon += `
                        </div>
                    </div>
                </div>
            </div>
            `;
            });
            htmlAcordeon += `</div>`;

            let htmlCalendario = `<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mt-4">`;
            (controls.data || controls).forEach(function(control) {
                let botonesHTML2 = '';
                if (window.canDelete) {

                    botonesHTML2 += `
                        <form action="{{ route('Controls.destroy', '') }}/${control.id}" method="POST" class="d-inline deleteControlForm">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="btn btn-danger p-2 deleteControl"
                                        data-id="${control.id}">
                                    EEliminar
                                </button>
                            </form>
                    `;
                }

                // Verificar permiso para editar
                if (window.canEdit) {
                    botonesHTML2 += `
                        <button type="button" class="btn btn-info p-2 editControlButton" data-id="${control.id}">
                                Editar
                            </button>
                    `;
                }
                htmlCalendario += `
            <div class="col">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-light">
                        <p class="text-muted text-center mb-0 small" id="day-${control.id}">${control.date}</p>
                        <h2 class="text-center mb-0" id="date-${control.id}">${control.date}</h2>
                        <p class="text-muted text-center mb-0 small" id="month-${control.id}">${control.date}</p>
                    </div>
                    <div class="card-body p-0">
                        <div class="overflow-auto" style="max-height: 300px;">
                            <ul class="list-group list-group-flush">
            `;
                control.inputs.forEach(function(input) {
                    htmlCalendario += `
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>${input.product.name}</span>
                    <span>${input.amount}</span>
                </li>
                `;
                });
                htmlCalendario += `
                            </ul>
                        </div>
                    </div>
                    <div class="m-2" style="display: flex; gap: 10px;align-items: flex-start;justify-content: center;">
                        ${botonesHTML2}
                    </div>
                </div>
            </div>
            `;
            });
            htmlCalendario += `</div>`;

            // Renderiza el contenido en los tabs
            $('#pills-home .media-body .mt-4').html(htmlAcordeon);
            $('#pills-profile .media-body').html(htmlCalendario);

            // Formatea las fechas después de renderizar
            formatCalendarDates();
            formatAccordionDates();
        }

        // Función para formatear fechas del calendario
        function formatCalendarDates() {
            document.querySelectorAll('[id^="day-"], [id^="date-"], [id^="month-"]').forEach(function(element) {
                const dateString = element.innerText.trim();
                const date = new Date(dateString + "T00:00:00Z");
                if (element.id.startsWith('day-')) {
                    element.innerText = date.toLocaleDateString('es-ES', {
                        weekday: 'long'
                    });
                } else if (element.id.startsWith('date-')) {
                    element.innerText = date.getUTCDate();
                } else if (element.id.startsWith('month-')) {
                    element.innerText = date.toLocaleDateString('es-ES', {
                        month: 'long',
                        year: 'numeric'
                    });
                }
            });
        }

        // Función para formatear fechas del acordeón
        function formatAccordionDates() {
            document.querySelectorAll('[class^="date-"]').forEach(function(element) {
                const dateString = element.innerText.trim();
                const [year, month, day] = dateString.split('-').map(Number);
                if (!day || !month || !year) return;
                const date = new Date(year, month - 1, day);
                if (isNaN(date.getTime())) return;
                const options = {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                };
                element.innerText = date.toLocaleDateString('es-PE', options);
            });
        }

        //funcione la paginacion
        function renderPagination(controls) {
            let html = '';
            if (controls.from !== undefined && controls.to !== undefined && controls.total !== undefined) {
                html += `<div class="mb-2 ms-2 small text-muted">
                    Mostrando ${controls.from} a ${controls.to} de ${controls.total} resultados
                </div>`;
            }
            if (controls.links) {
                html += `<ul class="pagination justify-content-end">`;
                controls.links.forEach(function(link) {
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
    </script>

    <!-- Scripts necesarios para exportar -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        // Exportar a Excel
        function exportControlsToExcel() {
            // Crear tabla temporal con los datos filtrados visibles
            const tableData = [];
            
            // Encabezados
            tableData.push(['Fecha', 'Producto', 'Cantidad', 'Stock Después']);
            
            // Obtener datos de los acordeones visibles
            document.querySelectorAll('#accordion-2 .card').forEach(control => {
                const fecha = control.querySelector('[class^="date-"]')?.textContent || '';
                const fechaOriginal = fecha.split(' - ')[0]; // Extraer solo la fecha
                
                // Obtener productos de cada control
                control.querySelectorAll('.col-md-6 .bg-light').forEach(producto => {
                    const nombreProducto = producto.querySelector('strong')?.textContent || '';
                    const cantidad = producto.querySelector('.text-end h5')?.textContent || '';
                    
                    if (nombreProducto && cantidad) {
                        tableData.push([fechaOriginal, nombreProducto, cantidad, '']);
                    }
                });
            });
            
            // Crear workbook y worksheet
            const ws = XLSX.utils.aoa_to_sheet(tableData);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Control de Insumos");
            
            // Descargar archivo
            const fileName = `control_insumos_${new Date().toISOString().slice(0,10)}.xlsx`;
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
        function exportControlsToCSV() {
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
            const fechaInicio = document.getElementById('fecha-inicio')?.value || '';
            const fechaFin = document.getElementById('fecha-fin')?.value || '';
            const searchValue = document.getElementById('search-input')?.value || '';
            
            const url = new URL('{{ route("controls.excel") }}', window.location.origin);
            if (fechaInicio) url.searchParams.append('fecha_inicio', fechaInicio);
            if (fechaFin) url.searchParams.append('fecha_fin', fechaFin);
            if (searchValue) url.searchParams.append('search', searchValue);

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
        function exportControlsToPDF() {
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
            const fechaInicio = document.getElementById('fecha-inicio')?.value || '';
            const fechaFin = document.getElementById('fecha-fin')?.value || '';
            const searchValue = document.getElementById('search-input')?.value || '';
            
            const url = new URL('{{ route("controls.pdf") }}', window.location.origin);
            if (fechaInicio) url.searchParams.append('fecha_inicio', fechaInicio);
            if (fechaFin) url.searchParams.append('fecha_fin', fechaFin);
            if (searchValue) url.searchParams.append('search', searchValue);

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
        function captureControlsTable() {
            const activeTab = document.querySelector('.tab-pane.active');
            
            Swal.fire({
                title: 'Generando captura...',
                text: 'Por favor, espera.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            html2canvas(activeTab, {
                scale: 2,
                useCORS: true,
                backgroundColor: '#ffffff'
            }).then(canvas => {
                Swal.close();
                
                // Crear enlace de descarga
                const link = document.createElement('a');
                link.download = `control_insumos_${new Date().toISOString().slice(0,10)}.png`;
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
