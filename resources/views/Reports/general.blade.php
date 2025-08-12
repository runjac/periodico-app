@extends('include.template')
@php
    $rol = Auth::user()->rol;
@endphp
@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-info text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Control General
        </h3>
        <nav aria-label="breadcrumb" class="d-flex align-items-center gap-2">

            <button class="btn btn-danger btn-sm dropdown-toggle" type="button" id="tutorialDropdown" data-bs-toggle="dropdown"
                aria-expanded="false">
                Tutoriales
            </button>
            <ul class="dropdown-menu" aria-labelledby="tutorialDropdown">
                <li>
                    <a class="dropdown-item" href="#" data-bs-toggle="modal"
                        data-bs-target="#modalTutorialListar">Listar</a>
                </li>

            </ul>

        </nav>
    </div>

    <div class="row">

        <div class="card shadow" bis_skin_checked="1">

            <div class="card-body" bis_skin_checked="1" style="padding: 20px 5px 20px 5px;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">
                        Lista de ingresos y egresos
                    </h4>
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

                <div class="row mb-4 g-2 align-items-center flex-wrap justify-content-between">
                    <div class="col-12 col-md-auto d-flex align-items-center gap-2">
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
                    <div class="col-12 col-md-2 d-flex align-items-center gap-2">
                        <label class="mb-0" style="font-size: 0.8125rem;">Tipo</label>
                        <select id="motion" class="js-example-basic-single"
                            style="width: 120px; font-size: 0.8rem; border: 1px solid #b8b8b8;">
                            <option value="">Todos</option>
                            <option value="Ingreso">Ingreso</option>
                            <option value="Egreso">Egreso</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex align-items-center gap-2">
                        <label class="mb-0" style="font-size: 0.8125rem;">Recibo</label>
                        <select class="js-example-basic-single" id="receipt_type" style="width:120px; font-size:0.8rem;"
                            name="receipt_type">
                            <option value="">Todos</option>
                            <option value="Factura">Factura</option>
                            <option value="Boleta">Boleta</option>
                            <option value="Sin recibo">Sin recibo</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex align-items-center gap-2">
                        <label class="mb-0" style="font-size: 0.8125rem;">Pago</label>
                        <select class="js-example-basic-single" style="width:120px; font-size:0.8rem;" name="payment_type"
                            id="payment_type">
                            <option value="">Todos</option>
                            <option value="Efectivo">Efectivo</option>
                            <option value="Tarjeta">Tarjeta</option>
                            <option value="Yape">Yape</option>
                            <option value="Plin">Plin</option>
                            <option value="Otros">Otros</option>
                        </select>
                    </div>

                </div>

                <div class="row mb-4">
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
                    <div class="col-12 col-md d-flex align-items-center gap-2">
                        <input type="search" id="search-input" class="form-control py-1"
                            style="font-size: 0.8rem; padding:14px !important; border: 1px solid #b8b8b8;"
                            placeholder="Buscar">
                    </div>
                </div>

                <!-- Acordeón principal para todos los gráficos -->
                <div class="row">
                    <div class="col-12">
                        <div class="accordion" id="chartsAccordion">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingCharts">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseCharts" aria-expanded="false"
                                        aria-controls="collapseCharts">
                                        <i class="mdi mdi-chart-pie me-2"></i> Gráficos y Visualizaciones
                                    </button>
                                </h2>
                                <div id="collapseCharts" class="accordion-collapse collapse"
                                    aria-labelledby="headingCharts" data-bs-parent="#chartsAccordion">
                                    <div class="accordion-body">
                                        <!-- Fila de gráficos principales -->
                                        <div class="row mb-4">
                                            <!-- Gráfico de totales -->
                                            <div class="col-lg-4 col-12 mb-4">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-header bg-light">
                                                        <h6 class="mb-0" style="font-weight: 500;">Totales por Tipo</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <canvas id="doughnutChart" class="chartjs mb-3"></canvas>
                                                        <ul
                                                            class="doughnut-legend d-flex justify-content-around ps-0 mb-2 pt-1">
                                                            <li class="ct-series-0 d-flex flex-column">
                                                                <h6 class="mb-0"
                                                                    style="font-weight: 500; font-size: 1rem;">Ingreso</h6>
                                                                <span
                                                                    class="badge badge-dot my-2 cursor-pointer rounded-pill"
                                                                    style="background-color: #28a745;width:35px; height:6px;"></span>
                                                                <div class="text-body-secondary"
                                                                    style="font-weight: 400; font-size: 1rem;"
                                                                    id="ingreso-total"></div>
                                                            </li>
                                                            <li class="ct-series-1 d-flex flex-column">
                                                                <h6 class="mb-0"
                                                                    style="font-weight: 500; font-size: 1rem;">Egreso</h6>
                                                                <span
                                                                    class="badge badge-dot my-2 cursor-pointer rounded-pill"
                                                                    style="background-color: #17a2b8;width:35px; height:6px;"></span>
                                                                <div class="text-body-secondary"
                                                                    style="font-weight: 400; font-size: 1rem;"
                                                                    id="egreso-total"></div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Gráfico de métodos de pago -->
                                            <div class="col-lg-4 col-12 mb-4">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-header bg-light">
                                                        <h6 class="mb-0" style="font-weight: 500;">Métodos de Pago</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div style="height: 280px;">
                                                            <canvas id="paymentChart" class="chartjs"></canvas>
                                                        </div>
                                                        <div id="payment-legend"
                                                            class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Gráfico de tipos de recibo -->
                                            <div class="col-lg-4 col-12 mb-4">
                                                <div class="card h-100 border-0 shadow-sm">
                                                    <div class="card-header bg-light">
                                                        <h6 class="mb-0" style="font-weight: 500;">Tipos de Recibo</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div style="height: 280px;">
                                                            <canvas id="receiptChart" class="chartjs"></canvas>
                                                        </div>
                                                        <div id="receipt-legend"
                                                            class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Gráfico de evolución mensual -->
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="card border-0 shadow-sm">
                                                    <div class="card-header bg-light">
                                                        <h6 class="mb-0" style="font-weight: 500;">Evolución Mensual de
                                                            Ingresos vs Egresos</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <div style="height: 400px;">
                                                            <canvas id="monthlyChart" class="chartjs"></canvas>
                                                        </div>
                                                        <div class="d-flex justify-content-center mt-3">
                                                            <div class="d-flex align-items-center me-4">
                                                                <span class="badge badge-dot me-2"
                                                                    style="background-color: #28a745; width: 12px; height: 12px;"></span>
                                                                <small class="text-muted"
                                                                    style="font-weight: 400; font-size: 0.9rem;">Ingresos</small>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="badge badge-dot me-2"
                                                                    style="background-color: #17a2b8; width: 12px; height: 12px;"></span>
                                                                <small class="text-muted"
                                                                    style="font-weight: 400; font-size: 0.9rem;">Egresos</small>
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
                    </div>
                </div>

                <div class="row">
                    <!-- Tabla de Ingresos -->
                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0" style="font-weight: 300; color: #4CAF50;">
                                    <i class="mdi mdi-arrow-up text-success"></i> Ingresos
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div id="ingresos-list" style="overflow: auto; max-height: 500px;">
                                    <table class="table table-striped mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="font-weight: 300;">Recibo</th>
                                                <th style="font-weight: 300;">Fecha</th>
                                                <th style="font-weight: 300;">Cliente</th>
                                                <th style="font-weight: 300;">Monto</th>
                                                <th style="font-weight: 300;">Pago</th>
                                                <th style="font-weight: 300;">Ver</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($expenses->where('motion', 'Ingreso' ) as $expense)
                                                    
                                                    
                                                    <tr>
                                                        <td style="font-weight: 300;">
                                                            {{ $expense->receipts->receipt_type ?? '-' }}
                                                            <span class="badge rounded-pill bg-success text-white">
                                                                #{{ $expense->receipts->serie ?? '-' }}-{{ $expense->receipts->number ?? '-' }}
                                                            </span>
                                                        </td>
                                                        <td style="font-weight: 300;">{{ $expense->date ?? '-' }}</td>
                                                        <td style="font-weight: 300;">
                                                            {{ substr($expense->receipts->customers->name ?? '-', 0, 20) }}</td>
                                                        <td class="text-success" style="font-weight: 300;">
                                                            S/ {{ $expense->receipts->total ?? '-' }}
                                                            <i class="mdi mdi-arrow-up"></i>
                                                        </td>
                                                        @php
                                                            $pago = $expense->receipts->payment_type ?? '';
                                                            $badgeClass = 'badge-secondary';
                                                            if ($pago === 'Efectivo') {
                                                                $badgeClass = 'badge-success';
                                                            } elseif ($pago === 'Tarjeta') {
                                                                $badgeClass = 'badge-primary';
                                                            } elseif ($pago === 'Yape') {
                                                                $badgeClass = 'badge-success';
                                                            } elseif ($pago === 'Plin') {
                                                                $badgeClass = 'badge-warning';
                                                            }
                                                        @endphp
                                                        <td>
                                                            <label class="badge {{ $badgeClass }}"
                                                                style="font-weight: 300;">{{ $pago }}</label>
                                                        </td>
                                                        <td>
                                                            <a href="#" class="showDetailBtn"
                                                                data-id="{{ $expense->id }}">
                                                                <i class="mdi mdi-eye text-success"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <tr id="detail-row-{{ $expense->id }}" style="display:none;">
                                                        <td colspan="6" class="p-0 border-0">
                                                            <div id="detail-content-{{ $expense->id }}"></div>
                                                        </td>
                                                    </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de Egresos -->
                    <div class="col-lg-6">
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0" style="font-weight: 300; color: #f44336;">
                                    <i class="mdi mdi-arrow-down text-danger"></i> Egresos
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div id="egresos-list" style="overflow: auto; max-height: 500px;">
                                    <table class="table table-striped mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="font-weight: 300;">Recibo</th>
                                                <th style="font-weight: 300;">Fecha</th>
                                                <th style="font-weight: 300;">Proveedor</th>
                                                <th style="font-weight: 300;">Monto</th>
                                                <th style="font-weight: 300;">Pago</th>
                                                <th style="font-weight: 300;">Ver</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($expenses->where('motion', 'Egreso') as $expense)
                                                <tr>
                                                    <td style="font-weight: 300;">
                                                        {{ $expense->receipts->receipt_type ?? '-' }}
                                                        <span class="badge rounded-pill bg-danger text-white">
                                                            #{{ $expense->receipts->number ?? '-' }}
                                                        </span>
                                                    </td>
                                                    <td style="font-weight: 300;">{{ $expense->date ?? '-' }}</td>
                                                    <td style="font-weight: 300;">
                                                        {{ substr($expense->receipts->suppliers->razon_social ?? '-', 0, 20) }}
                                                    </td>
                                                    <td class="text-danger" style="font-weight: 300;">
                                                        S/ {{ $expense->receipts->total ?? '-' }}
                                                        <i class="mdi mdi-arrow-down"></i>
                                                    </td>
                                                    @php
                                                        $pago = $expense->receipts->payment_type ?? '';
                                                        $badgeClass = 'badge-secondary';
                                                        if ($pago === 'Efectivo') {
                                                            $badgeClass = 'badge-danger';
                                                        } elseif ($pago === 'Tarjeta') {
                                                            $badgeClass = 'badge-primary';
                                                        } elseif ($pago === 'Yape') {
                                                            $badgeClass = 'badge-success';
                                                        } elseif ($pago === 'Plin') {
                                                            $badgeClass = 'badge-warning';
                                                        }
                                                    @endphp
                                                    <td>
                                                        <label class="badge {{ $badgeClass }}"
                                                            style="font-weight: 300;">{{ $pago }}</label>
                                                    </td>
                                                    <td>
                                                        <a href="#" class="showDetailBtn"
                                                            data-id="{{ $expense->id }}">
                                                            <i class="mdi mdi-eye text-danger"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr id="detail-row-{{ $expense->id }}" style="display:none;">
                                                    <td colspan="6" class="p-0 border-0">
                                                        <div id="detail-content-{{ $expense->id }}"></div>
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

                <div class="card-body" id="pagination-container">
                    {{ $expenses->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>

    @extends('Reports.tutoriales')
@endsection

@section('script')
    <!--paginacion-->

    <!--filtro para mostrar productos-->
    <script>
        $(document).on('click', '.showDetailBtn', function(e) {
            e.preventDefault();
            var expenseId = $(this).data('id');
            var $detailRow = $('#detail-row-' + expenseId);
            var $detailContent = $('#detail-content-' + expenseId);

            // Si ya está visible, oculta y sale
            if ($detailRow.is(':visible')) {
                $detailRow.hide();
                $detailContent.html('');
                return;
            }

            // Oculta otros detalles abiertos
            $('tr[id^="detail-row-"]').hide();
            $('div[id^="detail-content-"]').html('');

            // Muestra loader
            $detailContent.html('<div class="text-center p-4"><div class="spinner-border"></div></div>');
            $detailRow.show();

            $.ajax({
                url: '{{ route('ReportGeneral.show', '') }}/' + expenseId, // Ajusta la ruta
                type: "GET",
                success: function(response) {
                    // Detecta qué relación tiene datos y arma el HTML correspondiente
                    let html = '';
                    if (response.receipts.purchased_products && response.receipts.purchased_products
                        .length > 0) {
                        html = renderPurchasedProducts(response);
                    } else if (response.receipts.purchased_others && response.receipts.purchased_others
                        .length > 0) {
                        html = renderPurchasedOthers(response);
                    } else if (response.receipts.manual_sales && response.receipts.manual_sales.length >
                        0) {
                        html = renderManualSales(response);
                    } else {
                        html = '<div class="text-center p-4 text-muted">Sin detalle</div>';
                    }
                    $detailContent.html(html);
                },
                error: function() {
                    $detailContent.html(
                        '<div class="text-danger p-4">Error al cargar el detalle.</div>');
                }
            });
        });

        // Funciones para renderizar cada tipo de detalle
        function renderPurchasedProducts(expense) {
            let html = `<div class="table-responsive"><div style="min-width:600px;"><div class="card-body p-4">
                <div class="row fw-medium text-muted mb-3 px-1">
                    <div class="col-6 text-dark">Producto</div>
                    <div class="col-3 text-end text-dark">Cantidad</div>
                    <div class="col-3 text-end text-dark">Subtotal</div>
                </div>
                <hr class="mb-4" style="background-color: #e9ecef; opacity: 0.7;">
                <div class="mb-4">`;
            expense.receipts.purchased_products.forEach(function(item) {
                html += `<div class="row align-items-center mb-4">
                    <div class="col-6 mb-2 mb-md-0">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle p-2 me-3 bg-teal-light">
                                <i class="mdi mdi-package-variant-closed text-teal"></i>
                            </div>
                            <div>
                                <div class="fw-medium">${item.product.name}</div>
                                <div class="small text-muted">ID: ${item.product.code}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-3 text-end">
                        <span class="badge rounded-pill bg-teal-light text-teal">${item.quantity} u</span>
                    </div>
                    <div class="col-3 text-end fw-medium">
                        ${parseFloat(item.total_price).toFixed(2)}
                    </div>
                </div>`;
            });
            html += `</div>${renderInfoAdicional(expense)}</div>${renderFooter(expense)}</div></div>`;
            return html;
        }

        function renderPurchasedOthers(expense) {
            let html = `<div class="table-responsive"><div style="min-width:600px;"><div class="card-body p-4">
                <div class="row fw-medium text-muted mb-3 px-1">
                    <div class="col-6 text-dark">Producto</div>
                    <div class="col-3 text-end text-dark">Cantidad</div>
                    <div class="col-3 text-end text-dark">Subtotal</div>
                </div>
                <hr class="mb-4" style="background-color: #e9ecef; opacity: 0.7;">
                <div class="mb-4">`;
            expense.receipts.purchased_others.forEach(function(item) {
                html += `<div class="row align-items-center mb-4">
                    <div class="col-6 mb-2 mb-md-0">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle p-2 me-3 bg-teal-light">
                                <i class="mdi mdi-package-variant-closed text-teal"></i>
                            </div>
                            <div>
                                <div class="fw-medium">${item.detail}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-3 text-end">
                        <span class="badge rounded-pill bg-teal-light text-teal">${item.amount}</span>
                    </div>
                    <div class="col-3 text-end fw-medium">
                        ${parseFloat(item.total_price).toFixed(2)}
                    </div>
                </div>`;
            });
            html += `</div>${renderInfoAdicional(expense)}</div>${renderFooter(expense)}</div></div>`;
            return html;
        }

        function renderManualSales(expense) {
            let html = `<div class="table-responsive"><div style="min-width:600px;"><div class="card-body p-4">
                <div class="row fw-medium text-muted mb-3 px-1">
                    <div class="col-6 text-dark">Producto</div>
                    <div class="col-3 text-end text-dark">Cantidad</div>
                    <div class="col-3 text-end text-dark">Subtotal</div>
                </div>
                <hr class="mb-4" style="background-color: #e9ecef; opacity: 0.7;">
                <div class="mb-4">`;
            expense.receipts.manual_sales.forEach(function(item) {
                html += `<div class="row align-items-center mb-4">
                    <div class="col-6 mb-2 mb-md-0">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle p-2 me-3 bg-teal-light">
                                <i class="mdi mdi-package-variant-closed text-teal"></i>
                            </div>
                            <div>
                                <div class="fw-medium">${item.detail}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-3 text-end">
                        <span class="badge rounded-pill bg-teal-light text-teal">${item.amount}</span>
                    </div>
                    <div class="col-3 text-end fw-medium">
                        ${parseFloat(item.total_price).toFixed(2)}
                    </div>
                </div>`;
            });
            html += `</div>${renderInfoAdicional(expense)}</div>${renderFooter(expense)}</div></div>`;
            return html;
        }

        // Información adicional y footer (puedes personalizar)
        function renderInfoAdicional(expense) {
            return `
            <div class="mt-4 pt-3 border-top">
                <div class="card border-0 rounded-3" style="background-color: #f8f9fa;">
                    <div class="card-body p-3">
                        <h6 class="mb-3 text-muted text-dark">Información Adicional</h6>
                        <div class="row g-3" id="additional-info">
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted text-dark">Método de pago:</span>
                                    <span class="fw-medium">${expense.receipts.payment_type ?? '-'}</span>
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
        }

        function renderFooter(expense) {
            return `
            <div class="card-footer p-4" style="background-color: #f8f9fa;">
                <div class="row" id="additional-footer">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="small text-muted mb-1 text-dark">
                            Recibo Registrada el ${expense.date ?? '-'}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex flex-column align-items-md-end">
                            <div class="d-flex justify-content-between text-muted w-100 w-md-75 mb-1 text-dark">
                                <span>Subtotal:</span>
                                <span>
                                    ${
                                        expense.receipts.subtotal !== undefined && !isNaN(parseFloat(expense.receipts.subtotal))
                                            ? parseFloat(expense.receipts.subtotal).toFixed(2)
                                            : '0.00'
                                    }
                                </span>
                                </div>
                                <div class="d-flex justify-content-between text-muted w-100 w-md-75 mb-1 text-dark">
                                    <span>Impuestos:</span>
                                    <span>
                                        ${
                                            expense.receipts.igv !== undefined && !isNaN(parseFloat(expense.receipts.igv))
                                                ? parseFloat(expense.receipts.igv).toFixed(2)
                                                : '0.00'
                                        }
                                    </span>
                                </div>
                            <div class="d-flex justify-content-between w-100 w-md-75 mt-2 pt-2 border-top">
                                <span class="fw-bold">Total:</span>
                                <span class="fw-bold fs-5 text-teal">$${expense.receipts.total !== undefined ? parseFloat(expense.receipts.total).toFixed(2) : '0.00'}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
        }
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


    @php
        $totalIngreso = $expenses->where('motion', 'Ingreso')->sum(fn($e) => $e->receipts->total ?? 0);
        $totalEgreso = $expenses->where('motion', 'Egreso')->sum(fn($e) => $e->receipts->total ?? 0);
    @endphp

    <script>
        let doughnutChartInstance = null;
        let paymentChartInstance = null;
        let receiptChartInstance = null;
        let monthlyChartInstance = null;

        function updateDiaryChartAndTotals(expenses) {
            let totalIngreso = 0;
            let totalEgreso = 0;
            (expenses.data || expenses).forEach(function(expense) {
                let total = parseFloat(expense.receipts?.total) || 0;
                if (expense.motion === 'Ingreso') totalIngreso += total;
                if (expense.motion === 'Egreso') totalEgreso += total;
            });

            // Actualiza leyenda
            document.getElementById('ingreso-total').textContent = totalIngreso.toLocaleString('es-PE', {
                style: 'currency',
                currency: 'PEN'
            });
            document.getElementById('egreso-total').textContent = totalEgreso.toLocaleString('es-PE', {
                style: 'currency',
                currency: 'PEN'
            });

            // Actualiza o crea el gráfico con colores como la segunda imagen
            let ctx = document.getElementById('doughnutChart').getContext('2d');
            if (doughnutChartInstance) {
                doughnutChartInstance.data.datasets[0].data = [totalIngreso, totalEgreso];
                doughnutChartInstance.update();
            } else {
                doughnutChartInstance = new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Ingreso', 'Egreso'],
                        datasets: [{
                            data: [totalIngreso, totalEgreso],
                            backgroundColor: ['#28a745', '#17a2b8'], // Verde y azul como en tu imagen
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        }

        function updatePaymentMethodChart(expenses) {
            let paymentMethodsIngreso = {};
            let paymentMethodsEgreso = {};

            (expenses.data || expenses).forEach(function(expense) {
                let paymentType = expense.receipts?.payment_type || 'Sin especificar';
                let total = parseFloat(expense.receipts?.total) || 0;

                if (expense.motion === 'Ingreso') {
                    if (paymentMethodsIngreso[paymentType]) {
                        paymentMethodsIngreso[paymentType] += total;
                    } else {
                        paymentMethodsIngreso[paymentType] = total;
                    }
                } else if (expense.motion === 'Egreso') {
                    if (paymentMethodsEgreso[paymentType]) {
                        paymentMethodsEgreso[paymentType] += total;
                    } else {
                        paymentMethodsEgreso[paymentType] = total;
                    }
                }
            });

            // Combinar ambos con prefijos para diferenciar
            let combinedData = {};
            Object.keys(paymentMethodsIngreso).forEach(key => {
                combinedData[`${key} (Ingreso)`] = paymentMethodsIngreso[key];
            });
            Object.keys(paymentMethodsEgreso).forEach(key => {
                combinedData[`${key} (Egreso)`] = paymentMethodsEgreso[key];
            });

            let labels = Object.keys(combinedData);
            let data = Object.values(combinedData);
            let colors = ['#a8d8a8', '#ff9999', '#87ceeb', '#ffd700', '#dda0dd',
            '#f0c674']; // Colores un poco más fuertes pero suaves

            // Actualizar leyenda con valores totales
            let legendHtml = '';
            labels.forEach((label, index) => {
                legendHtml += `
                    <div class="d-flex align-items-center me-3 mb-2">
                        <span class="badge badge-dot me-2" style="background-color: ${colors[index % colors.length]}; width: 12px; height: 12px;"></span>
                        <small class="text-muted fw-bold" style="font-weight: 500; font-size: 0.9rem;">${label}: ${data[index].toLocaleString('es-PE', { style: 'currency', currency: 'PEN' })}</small>
                    </div>
                `;
            });
            document.getElementById('payment-legend').innerHTML = legendHtml;

            // Actualizar o crear gráfico de barras horizontales
            let ctx = document.getElementById('paymentChart').getContext('2d');
            if (paymentChartInstance) {
                paymentChartInstance.data.labels = labels;
                paymentChartInstance.data.datasets[0].data = data;
                paymentChartInstance.data.datasets[0].backgroundColor = colors.slice(0, labels.length);
                paymentChartInstance.update();
            } else {
                paymentChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Monto Total',
                            data: data,
                            backgroundColor: colors.slice(0, labels.length),
                            borderColor: colors.slice(0, labels.length),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        indexAxis: 'y', // Esto hace que las barras sean horizontales
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'Total: ' + context.parsed.x.toLocaleString('es-PE', {
                                            style: 'currency',
                                            currency: 'PEN'
                                        });
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'S/ ' + value.toLocaleString();
                                    }
                                }
                            },
                            y: {
                                ticks: {
                                    font: {
                                        size: 10
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }

        function updateMonthlyEvolutionChart(expenses) {
            // Procesar datos por mes
            let monthlyData = {};

            (expenses.data || expenses).forEach(function(expense) {
                if (expense.date && expense.receipts?.total) {
                    // Extraer año-mes de la fecha
                    let date = new Date(expense.date);
                    let monthKey = date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0');

                    if (!monthlyData[monthKey]) {
                        monthlyData[monthKey] = {
                            ingresos: 0,
                            egresos: 0
                        };
                    }

                    let total = parseFloat(expense.receipts.total) || 0;
                    if (expense.motion === 'Ingreso') {
                        monthlyData[monthKey].ingresos += total;
                    } else if (expense.motion === 'Egreso') {
                        monthlyData[monthKey].egresos += total;
                    }
                }
            });

            // Ordenar meses y crear arrays para el gráfico
            let sortedMonths = Object.keys(monthlyData).sort();
            let labels = sortedMonths.map(month => {
                let [year, monthNum] = month.split('-');
                let monthNames = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                    'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
                ];
                return monthNames[parseInt(monthNum) - 1] + ' ' + year;
            });

            let ingresosData = sortedMonths.map(month => monthlyData[month].ingresos);
            let egresosData = sortedMonths.map(month => monthlyData[month].egresos);

            // Actualizar o crear gráfico de líneas
            let ctx = document.getElementById('monthlyChart').getContext('2d');
            if (monthlyChartInstance) {
                monthlyChartInstance.data.labels = labels;
                monthlyChartInstance.data.datasets[0].data = ingresosData;
                monthlyChartInstance.data.datasets[1].data = egresosData;
                monthlyChartInstance.update();
            } else {
                monthlyChartInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Ingresos',
                            data: ingresosData,
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#28a745',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 6
                        }, {
                            label: 'Egresos',
                            data: egresosData,
                            borderColor: '#17a2b8',
                            backgroundColor: 'rgba(23, 162, 184, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#17a2b8',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false // Usamos la leyenda personalizada
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' +
                                            context.parsed.y.toLocaleString('es-PE', {
                                                style: 'currency',
                                                currency: 'PEN'
                                            });
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    color: 'rgba(0,0,0,0.1)'
                                },
                                ticks: {
                                    maxRotation: 45
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0,0,0,0.1)'
                                },
                                ticks: {
                                    callback: function(value) {
                                        return 'S/ ' + value.toLocaleString();
                                    }
                                }
                            }
                        },
                        interaction: {
                            mode: 'nearest',
                            axis: 'x',
                            intersect: false
                        }
                    }
                });
            }
        }

        function updateReceiptTypeChart(expenses) {
            let receiptTypesIngreso = {};
            let receiptTypesEgreso = {};

            (expenses.data || expenses).forEach(function(expense) {
                let receiptType = expense.receipts?.receipt_type || 'Sin especificar';
                let total = parseFloat(expense.receipts?.total) || 0;

                if (expense.motion === 'Ingreso') {
                    if (receiptTypesIngreso[receiptType]) {
                        receiptTypesIngreso[receiptType] += total;
                    } else {
                        receiptTypesIngreso[receiptType] = total;
                    }
                } else if (expense.motion === 'Egreso') {
                    if (receiptTypesEgreso[receiptType]) {
                        receiptTypesEgreso[receiptType] += total;
                    } else {
                        receiptTypesEgreso[receiptType] = total;
                    }
                }
            });

            // Combinar ambos con prefijos para diferenciar
            let combinedData = {};
            Object.keys(receiptTypesIngreso).forEach(key => {
                combinedData[`${key} (Ingreso)`] = receiptTypesIngreso[key];
            });
            Object.keys(receiptTypesEgreso).forEach(key => {
                combinedData[`${key} (Egreso)`] = receiptTypesEgreso[key];
            });

            let labels = Object.keys(combinedData);
            let data = Object.values(combinedData);
            let colors = ['#a8d8a8', '#ff9999', '#87ceeb', '#ffd700', '#dda0dd',
            '#f0c674']; // Colores un poco más fuertes pero suaves

            // Actualizar leyenda con valores totales
            let legendHtml = '';
            labels.forEach((label, index) => {
                legendHtml += `
                    <div class="d-flex align-items-center me-3 mb-2">
                        <span class="badge badge-dot me-2" style="background-color: ${colors[index % colors.length]}; width: 12px; height: 12px;"></span>
                        <small class="text-muted fw-bold" style="font-weight: 500; font-size: 0.9rem;">${label}: ${data[index].toLocaleString('es-PE', { style: 'currency', currency: 'PEN' })}</small>
                    </div>
                `;
            });
            document.getElementById('receipt-legend').innerHTML = legendHtml;

            // Actualizar o crear gráfico de barras verticales
            let ctx = document.getElementById('receiptChart').getContext('2d');
            if (receiptChartInstance) {
                receiptChartInstance.data.labels = labels;
                receiptChartInstance.data.datasets[0].data = data;
                receiptChartInstance.data.datasets[0].backgroundColor = colors.slice(0, labels.length);
                receiptChartInstance.update();
            } else {
                receiptChartInstance = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Monto Total',
                            data: data,
                            backgroundColor: colors.slice(0, labels.length),
                            borderColor: colors.slice(0, labels.length),
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'Total: ' + context.parsed.y.toLocaleString('es-PE', {
                                            style: 'currency',
                                            currency: 'PEN'
                                        });
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'S/ ' + value.toLocaleString();
                                    }
                                }
                            },
                            x: {
                                ticks: {
                                    maxRotation: 45,
                                    minRotation: 0,
                                    font: {
                                        size: 9
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }


        $(document).ready(function() {
            function fetchGeneralExpenses(url = "{{ route('ReportGeneral.content') }}") {
                let perPage = $('#datatable-length').val();
                let search = $('#search-input').val();
                let motion = $('#motion').val();
                let receipt_type = $('#receipt_type').val();
                let payment_type = $('#payment_type').val();
                let fechaInicio = $('#fecha-inicio').val();
                let fechaFin = $('#fecha-fin').val();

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
                        search: search,
                        motion: motion,
                        receipt_type: receipt_type,
                        payment_type: payment_type,
                        fecha_inicio: fechaInicio,
                        fecha_fin: fechaFin
                    },
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        renderGeneralExpenses(response.expenses);
                        renderGeneralPagination(response.expenses);
                        updateDiaryChartAndTotals(response.expenses);
                        updatePaymentMethodChart(response.expenses);
                        updateReceiptTypeChart(response.expenses);
                        updateMonthlyEvolutionChart(response.expenses);
                    }
                });
            }

            $('#datatable-length, #motion, #receipt_type, #payment_type').on('change', function() {
                fetchGeneralExpenses();
            });
            $('#fecha-inicio, #fecha-fin').on('change', function() {
                fetchGeneralExpenses();
            });
            $('#search-input').on('input', function() {
                fetchGeneralExpenses();
            });
            $(document).on('click', '.pagination-link', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');
                fetchGeneralExpenses(url);
            });

            function renderGeneralExpenses(expenses) {
                // Separar ingresos y egresos
                let ingresos = (expenses.data || expenses).filter(expense => expense.motion === 'Ingreso');
                let egresos = (expenses.data || expenses).filter(expense => expense.motion === 'Egreso');

                // Renderizar tabla de ingresos
                let ingresosHtml = `
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="font-weight: 300;">Recibo</th>
                            <th style="font-weight: 300;">Fecha</th>
                            <th style="font-weight: 300;">Cliente</th>
                            <th style="font-weight: 300;">Monto</th>
                            <th style="font-weight: 300;">Pago</th>
                            <th style="font-weight: 300;">Ver</th>
                        </tr>
                    </thead>
                    <tbody>
                `;

                ingresos.forEach(function(expense) {
                    let pago = expense.receipts?.payment_type ?? '';
                    let badgeClass = 'badge-secondary';
                    if (pago === 'Efectivo') badgeClass = 'badge-success';
                    else if (pago === 'Tarjeta') badgeClass = 'badge-primary';
                    else if (pago === 'Yape') badgeClass = 'badge-success';
                    else if (pago === 'Plin') badgeClass = 'badge-warning';

                    ingresosHtml += `<tr>
                        <td style="font-weight: 300;">
                            ${expense.receipts?.receipt_type ?? ''}
                            <span class="badge rounded-pill bg-success text-white">
                                #${expense.receipts?.serie ?? ''}-${expense.receipts?.number ?? ''}
                            </span>
                        </td>
                        <td style="font-weight: 300;">${expense.date ?? ''}</td>
                        <td style="font-weight: 300;">${expense.receipts?.customers?.name ? expense.receipts.customers.name.substring(0, 20) : '-'}</td>
                        <td class="text-success" style="font-weight: 300;">
                            S/ ${expense.receipts?.total ?? ''} <i class="mdi mdi-arrow-up"></i>
                        </td>
                        <td><label class="badge ${badgeClass}" style="font-weight: 300;">${pago}</label></td>
                        <td>
                            <a href="#" class="showDetailBtn" data-id="${expense.id}">
                                <i class="mdi mdi-eye text-success"></i>
                            </a>
                        </td>
                    </tr>
                    <tr id="detail-row-${expense.id}" style="display:none;">
                        <td colspan="6" class="p-0 border-0">
                            <div id="detail-content-${expense.id}"></div>
                        </td>
                    </tr>`;
                });

                ingresosHtml += `</tbody></table>`;
                $('#ingresos-list').html(ingresosHtml);

                // Renderizar tabla de egresos
                let egresosHtml = `
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="font-weight: 300;">Recibo</th>
                            <th style="font-weight: 300;">Fecha</th>
                            <th style="font-weight: 300;">Proveedor</th>
                            <th style="font-weight: 300;">Monto</th>
                            <th style="font-weight: 300;">Pago</th>
                            <th style="font-weight: 300;">Ver</th>
                        </tr>
                    </thead>
                    <tbody>
                `;

                egresos.forEach(function(expense) {
                    let pago = expense.receipts?.payment_type ?? '';
                    let badgeClass = 'badge-secondary';
                    if (pago === 'Efectivo') badgeClass = 'badge-danger';
                    else if (pago === 'Tarjeta') badgeClass = 'badge-primary';
                    else if (pago === 'Yape') badgeClass = 'badge-success';
                    else if (pago === 'Plin') badgeClass = 'badge-warning';

                    egresosHtml += `<tr>
                        <td style="font-weight: 300;">
                            ${expense.receipts?.receipt_type ?? ''}
                            <span class="badge rounded-pill bg-danger text-white">
                                #${expense.receipts?.number ?? ''}
                            </span>
                        </td>
                        <td style="font-weight: 300;">${expense.date ?? ''}</td>
                        <td style="font-weight: 300;">${expense.receipts?.suppliers?.razon_social ? expense.receipts.suppliers.razon_social.substring(0, 20) : '-'}</td>
                        <td class="text-danger" style="font-weight: 300;">
                            S/ ${expense.receipts?.total ?? ''} <i class="mdi mdi-arrow-down"></i>
                        </td>
                        <td><label class="badge ${badgeClass}" style="font-weight: 300;">${pago}</label></td>
                        <td>
                            <a href="#" class="showDetailBtn" data-id="${expense.id}">
                                <i class="mdi mdi-eye text-danger"></i>
                            </a>
                        </td>
                    </tr>
                    <tr id="detail-row-${expense.id}" style="display:none;">
                        <td colspan="6" class="p-0 border-0">
                            <div id="detail-content-${expense.id}"></div>
                        </td>
                    </tr>`;
                });

                egresosHtml += `</tbody></table>`;
                $('#egresos-list').html(egresosHtml);
            }

            function renderGeneralPagination(expenses) {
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
                            html +=
                                `<li class="page-item disabled"><span class="page-link">${link.label}</span></li>`;
                        }
                    });
                    html += `</ul>`;
                }
                $('#pagination-container').html(html);
            }

            // Inicializa con los datos actuales de Blade
            updateDiaryChartAndTotals(@json($expenses));
            updatePaymentMethodChart(@json($expenses));
            updateReceiptTypeChart(@json($expenses));
            updateMonthlyEvolutionChart(@json($expenses));
        });

        // Funciones de exportación
        function getFilters() {
            return {
                search: document.getElementById('search-input').value,
                motion: document.getElementById('motion').value,
                receipt_type: document.getElementById('receipt_type').value,
                payment_type: document.getElementById('payment_type').value,
                fecha_inicio: document.getElementById('fecha-inicio').value,
                fecha_fin: document.getElementById('fecha-fin').value
            };
        }

        function buildUrlWithFilters(baseUrl, filters) {
            const url = new URL(baseUrl, window.location.origin);
            Object.keys(filters).forEach(key => {
                if (filters[key]) {
                    url.searchParams.append(key, filters[key]);
                }
            });
            return url.toString();
        }

        // Exportar a Excel (frontend usando SheetJS)
        function exportToExcel() {
            // Capturar las dos tablas (ingresos y egresos)
            const ingresosTable = document.querySelector('#ingresos-list table');
            const egresosTable = document.querySelector('#egresos-list table');

            if (!ingresosTable && !egresosTable) {
                Swal.fire({
                    icon: 'warning',
                    title: 'No hay datos',
                    text: 'No hay datos para exportar',
                    timer: 2000,
                    showConfirmButton: false
                });
                return;
            }

            try {
                const workbook = XLSX.utils.book_new();

                // Agregar hoja de Ingresos si existe
                if (ingresosTable) {
                    const ingresosClone = ingresosTable.cloneNode(true);
                    // Remover columna de acciones (última columna)
                    const ingresosHeaders = ingresosClone.querySelectorAll('thead th');
                    const lastHeaderIndex = ingresosHeaders.length - 1;
                    if (ingresosHeaders[lastHeaderIndex]) {
                        ingresosHeaders[lastHeaderIndex].remove();
                    }
                    const ingresosRows = ingresosClone.querySelectorAll('tbody tr');
                    ingresosRows.forEach(row => {
                        const cells = row.querySelectorAll('td');
                        if (cells[lastHeaderIndex]) {
                            cells[lastHeaderIndex].remove();
                        }
                    });

                    const ingresosSheet = XLSX.utils.table_to_sheet(ingresosClone);
                    XLSX.utils.book_append_sheet(workbook, ingresosSheet, "Ingresos");
                }

                // Agregar hoja de Egresos si existe
                if (egresosTable) {
                    const egresosClone = egresosTable.cloneNode(true);
                    // Remover columna de acciones (última columna)
                    const egresosHeaders = egresosClone.querySelectorAll('thead th');
                    const lastHeaderIndex = egresosHeaders.length - 1;
                    if (egresosHeaders[lastHeaderIndex]) {
                        egresosHeaders[lastHeaderIndex].remove();
                    }
                    const egresosRows = egresosClone.querySelectorAll('tbody tr');
                    egresosRows.forEach(row => {
                        const cells = row.querySelectorAll('td');
                        if (cells[lastHeaderIndex]) {
                            cells[lastHeaderIndex].remove();
                        }
                    });

                    const egresosSheet = XLSX.utils.table_to_sheet(egresosClone);
                    XLSX.utils.book_append_sheet(workbook, egresosSheet, "Egresos");
                }

                const fileName = `reporte_general_${new Date().toISOString().slice(0,10)}.xlsx`;
                XLSX.writeFile(workbook, fileName);

                Swal.fire({
                    icon: 'success',
                    title: 'Excel generado',
                    text: 'El archivo Excel se ha descargado correctamente',
                    timer: 2000,
                    showConfirmButton: false
                });
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo generar el archivo Excel'
                });
            }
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

            const filters = getFilters();
            const url = buildUrlWithFilters('{{ route('general.export.excel') }}', filters);

            window.open(url, '_blank');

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

            const filters = getFilters();
            const url = buildUrlWithFilters('{{ route('general.export.pdf') }}', filters);

            window.open(url, '_blank');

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

        // Capturar tablas como imagen
        function captureTable() {
            const contentContainer = document.querySelector('.card.shadow');

            Swal.fire({
                title: 'Generando captura...',
                text: 'Por favor, espera.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Expand accordion if collapsed to capture charts
            const chartsAccordion = document.querySelector('#collapseCharts');
            const wasCollapsed = chartsAccordion && !chartsAccordion.classList.contains('show');
            if (wasCollapsed) {
                chartsAccordion.classList.add('show');
            }

            setTimeout(() => {
                html2canvas(contentContainer, {
                    scale: 1.5,
                    useCORS: true,
                    backgroundColor: '#ffffff',
                    height: contentContainer.scrollHeight,
                    width: contentContainer.scrollWidth
                }).then(canvas => {
                    // Restore accordion state
                    if (wasCollapsed) {
                        chartsAccordion.classList.remove('show');
                    }

                    Swal.close();

                    // Crear enlace de descarga
                    const link = document.createElement('a');
                    link.download = `reporte_general_${new Date().toISOString().slice(0,10)}.png`;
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
                    // Restore accordion state in case of error
                    if (wasCollapsed) {
                        chartsAccordion.classList.remove('show');
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudo generar la captura'
                    });
                });
            }, 500);
        }
    </script>
@endsection
