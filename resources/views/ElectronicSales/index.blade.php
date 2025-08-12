@extends('include.template')

@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-info text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Facturación Electrónica
        </h3>
        <nav aria-label="breadcrumb" class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal"
                data-bs-target="#exampleModal-2">Registro<i class="mdi mdi-play-circle ms-1"></i></button>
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

    <button id="enviarFactura" class="btn btn-primary">Enviar Factura</button>
    <div id="factura-respuesta"></div>
    <button id="btn-imprimir-html" class="btn btn-success mt-2" style="display:block;">Imprimir contenido HTML</button>

    <div class="row">

        <div class="card" bis_skin_checked="1">

            <div class="card-body" bis_skin_checked="1" style="padding: 20px 5px 20px 5px;">
                <h4 class="card-title">Lista de Ventas Manuales</h4>

                <!-- Filtros y buscadores -->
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
                                                                            #{{ $expense->receipts->number }} <span
                                                                                class="">{{ $expense->description }}</span>&nbsp;
                                                                            &nbsp;&nbsp;&nbsp;&nbsp;
                                                                        </a>
                                                                    </h5>
                                                                </div>
                                                                <div class="d-flex gap-2">
                                                                    <button class="btn btn-sm btn-teal imprimir-btn"
                                                                        style="height: 35px;"
                                                                        data-target="contenedor-card-{{ $expense->id }}">
                                                                        <i class="mdi mdi-printer"></i>
                                                                    </button>

                                                                    <button type="button"
                                                                        class="btn btn-sm btn-info editManualSalesButton"
                                                                        data-id="{{ $expense->id }}">
                                                                        <i class="mdi mdi-pencil"></i>
                                                                    </button>
                                                                    <form
                                                                        action="{{ route('ManualSales.destroy', $expense->id) }}"
                                                                        method="POST" class="d-inline"
                                                                        style="height: 20px;">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-danger deleteManualSalesButton">
                                                                            <i class="mdi mdi-delete"></i>
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                            <div class="d-flex flex-wrap gap-2 mt-3">
                                                                <span class="badge rounded-pill badge-teal fs-13">
                                                                    <i class="mdi mdi-calendar me-1"></i>
                                                                    {{ $expense->date }}
                                                                </span>
                                                                <span class="badge rounded-pill badge-teal fs-13">
                                                                    <i class="mdi mdi-package-variant-closed me-1"></i>
                                                                    {{ $expense->receipts->manualSales->count() }}
                                                                    productos
                                                                </span>
                                                                <span class="badge rounded-pill badge-teal fs-13">
                                                                    <i class="mdi mdi-tag me-1"></i>
                                                                    {{ $expense->receipts->customers->name ?? 'Sin cliente' }}
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <!-- Products -->
                                                        <div class="table-responsive"
                                                            id="contenedor-card-{{ $expense->id }}">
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
                                                                            @foreach ($expense->receipts->manualSales as $manualSale)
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
                                                                                                    {{ $manualSale->detail }}
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="col-3 text-end">
                                                                                        <span
                                                                                            class="badge rounded-pill bg-teal-light text-teal">
                                                                                            {{ $manualSale->amount }}
                                                                                        </span>
                                                                                    </div>

                                                                                    <div class="col-3 text-end fw-medium">
                                                                                        {{ number_format($manualSale->total_price, 2) }}
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>

                                                                        <!-- Información Adicional -->
                                                                        <div class="mt-4 pt-3 border-top">
                                                                            <div class="card border-0 rounded-3"
                                                                                style="background-color: #f8f9fa;">
                                                                                <div class="card-body p-3">
                                                                                    <h6 class="mb-3 text-muted text-dark">
                                                                                        Información Adicional</h6>
                                                                                    <div class="row g-3"
                                                                                        id="additional-info">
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
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Footer -->
                                                                    <div class="card-footer p-4"
                                                                        style="background-color: #f8f9fa;">
                                                                        <div class="row" id="additional-footer">
                                                                            <div class="col-md-6 mb-3 mb-md-0">
                                                                                <div
                                                                                    class="small text-muted mb-1 text-dark">
                                                                                    Recibo Registrada el
                                                                                    {{ $expense->date }}
                                                                                </div>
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

    
    @include('ElectronicSales.create')
    @extends('ElectronicSales.edit')
    @extends('ElectronicSales.tutoriales')
@endsection

@section('script')
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- html2pdf.js -->

    <script>
        $('#enviarFactura').on('click', function() {
            Swal.fire({
                title: 'Enviando factura...',
                html: 'Por favor, espere mientras se envía la factura.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "{{ route('electronic-sales.send') }}",
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.close();
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Factura enviada correctamente',
                            html: `
                                <b>Respuesta SUNAT:</b><br>
                                <pre style="text-align:left;">${JSON.stringify(response.cdrResponse, null, 2)}</pre>
                                <a href="${response.xml}" target="_blank">Descargar XML</a><br>
                                <a href="${response.cdr}" target="_blank">Descargar CDR</a>
                            `
                        });

                        // Mostrar el contenido y el botón de imprimir
                        $('#factura-respuesta').html(
                            `<div class="alert alert-success">
                                <b>Respuesta SUNAT:</b>
                                <pre style="text-align:left;">${JSON.stringify(response.cdrResponse, null, 2)}</pre>
                                <a href="${response.xml}" target="_blank">Descargar XML</a><br>
                                <a href="${response.cdr}" target="_blank">Descargar CDR</a><br>
                                <a href="${response.pdf}" target="_blank">Descargar PDF</a><br>
                            </div>
                            <b>Vista previa:</b>
                            <div id="contenido-html" style="background:white;">${response.pagina}</div>`
                        );
                        $('#btn-imprimir-html').show();

                        // Generar y enviar el PDF automáticamente al backend
                        setTimeout(function() {
                            let element = document.getElementById('contenido-html');
                            if (element) {
                                html2pdf().from(element).outputPdf('blob').then(function(pdfBlob) {
                                    var formData = new FormData();
                                    formData.append('pdf', pdfBlob, 'factura.pdf');
                                    formData.append('_token', '{{ csrf_token() }}');

                                    fetch('{{ url("/guardar-pdf") }}', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.json())
                                    .then(data => {
                                        if(data.success) {
                                            // Puedes mostrar un enlace para descargar:
                                            $('#factura-respuesta').append(`<a href="${data.path}" target="_blank">Descargar PDF del servidor</a>`);
                                        } else {
                                            alert('Error al guardar el PDF en el servidor');
                                        }
                                    });
                                });
                            }
                        }, 500);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message
                        });
                        $('#factura-respuesta').html('');
                        $('#btn-imprimir-html').hide();
                    }
                },
                error: function(xhr) {
                    alert('Error al enviar la factura');
                }
            });
        });

        // Botón para imprimir manualmente el contenido HTML
        $('#btn-imprimir-html').on('click', function() {
            let element = document.getElementById('contenido-html');
            if (element) {
                html2pdf().from(element).save('factura.pdf');
            }
        });
    </script>
@endsection
