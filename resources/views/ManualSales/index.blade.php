{{-- filepath: resources/views/ManualSales/index.blade.php --}}
@extends('include.template')
@php
    $rol = Auth::user()->rol ?? null;
@endphp
@section('content')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-info text-white me-2">
                <i class="mdi mdi-home"></i>
            </span> Ventas Electronicas
        </h3>
        <nav aria-label="breadcrumb" class="d-flex align-items-center gap-2">
            @if ($rol && tienePermiso($rol, 'Ingresos', 'registrar'))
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
                    <h4 class="card-title mb-0">Lista de Ventas Electrónicas</h4>
                    @if ($rol && tienePermiso($rol, 'Ingresos', 'reporte'))
                        <div class="btn-group" role="group" aria-label="Exportar">
                            <button type="button" class="btn btn-success btn-sm" id="export-excel">
                                <i class="mdi mdi-file-excel"></i> Excel
                            </button>
                            <button type="button" class="btn btn-info btn-sm" id="export-csv">
                                <i class="mdi mdi-file-delimited"></i> CSV
                            </button>
                            <button type="button" class="btn btn-danger btn-sm" id="export-pdf">
                                <i class="mdi mdi-file-pdf"></i> PDF
                            </button>
                            <button type="button" class="btn btn-primary btn-sm" id="export-screenshot">
                                <i class="mdi mdi-camera"></i> Captura
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Filtros y buscadores -->
                <div class="row g-2 mb-4">
                    <div class="col-12 col-md-3">
                        <div class="d-flex align-items-center gap-2 w-100">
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
                    </div>
                    <div class="col-12 col-md-3 d-flex align-items-center gap-2">
                        <label class="mb-0" style="font-size: 0.8125rem;">Recibo</label>
                        <select class="js-example-basic-single" id="receipt_type" style="width:120px; font-size:0.8rem;"
                            name="receipt_type">
                            <option value="">Todos</option>
                            <option value="Factura">Factura</option>
                            <option value="Boleta">Boleta</option>
                            <option value="Boleta de credito">Boleta de credito</option>
                            <option value="Factura de credito">Factura de credito</option>
                            <option value="Sin recibo">Sin recibo</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="d-flex flex-wrap align-items-center gap-2 w-100">
                            <label class="mb-0" style="font-size: 0.8125rem;">Desde</label>
                            <input type="text" id="fecha-inicio" class="form-control py-1 flatpickr-input"
                                style="font-size: 0.8rem; border: 1px solid #b8b8b8; width: 110px; padding:10px !important;"
                                placeholder="Selecciona fecha">
                            <label class="mb-0 ms-2" style="font-size: 0.8125rem;">Hasta</label>
                            <input type="text" id="fecha-fin" class="form-control py-1 flatpickr-input"
                                style="font-size: 0.8rem; border: 1px solid #b8b8b8; width: 110px; padding:10px !important;"
                                placeholder="Selecciona fecha">
                        </div>
                    </div>
                    <div class="col-12 col-md-2">
                        <input type="search" id="search-input" class="form-control py-1"
                            style="font-size: 0.8rem; padding:10px !important; border: 1px solid #b8b8b8;"
                            placeholder="Buscar">
                    </div>
                </div>


                <div class="media" bis_skin_checked="1">
                    <div class="media-body w-100" bis_skin_checked="1">
                        <div class="">
                            <div class="p-3">
                                <div class="row">
                                    <div id="expenses-list" style="padding: 0px;">
                                        <div class="col-12 p-0">
                                            <div class="table-responsive">
                                                <table class="table table-striped" id="manual-sales-table"
                                                    style="--bs-table-striped-bg: rgba(0,0,0,.02);">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Fecha</th>
                                                            <th>Tipo/Número</th>
                                                            <th>Cliente</th>
                                                            <th>Total</th>
                                                            <th>Estado</th>
                                                            <th>Acciones</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($expenses as $expense)
                                                            <tr class="main-row" data-id="{{ $expense->id }}">
                                                                <td>{{ $expense->date }}</td>
                                                                <td>
                                                                    <div>
                                                                        <div class="">
                                                                            {{ $expense->receipts->receipt_type }}</div>
                                                                        <small
                                                                            class="text-muted">{{ $expense->receipts->serie ?? '' }}-{{ $expense->receipts->number ?? '' }}</small>
                                                                        @if ($expense->receipts->creditNote)
                                                                            <br><span
                                                                                class="badge bg-danger">Anulado {{ $expense->receipts->creditNote->recibo_anterior ?? '' }}</span>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <div>
                                                                            {{ Str::limit($expense->receipts->customers->name ?? 'Sin cliente', 50) }}
                                                                        </div>
                                                                        <small
                                                                            class="text-muted">{{ $expense->receipts->customers->dni ?? '' }}</small>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <span
                                                                        class="fw-bold text-success">S/{{ number_format($expense->receipts->total, 2) }}</span>
                                                                </td>
                                                                <td>
                                                                    @if ($expense->receipts->payment_mode == 'credito')
                                                                        @php
                                                                            $cuotasPendientes = $expense->receipts->cuotas
                                                                                ->where('estado', 'pendiente')
                                                                                ->count();
                                                                            $cuotasPagadas = $expense->receipts->cuotas
                                                                                ->where('estado', 'pagado')
                                                                                ->count();
                                                                        @endphp
                                                                        @if ($cuotasPendientes > 0)
                                                                            <span
                                                                                class="badge bg-warning">{{ $cuotasPendientes }}
                                                                                Pendientes</span>
                                                                        @else
                                                                            <span class="badge bg-success">Pagado</span>
                                                                        @endif
                                                                    @else
                                                                        <span class="badge bg-success">Al Contado</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <div class="btn-group" role="group">
                                                                        <button type="button"
                                                                            class="btn btn-sm btn-primary toggle-details"
                                                                            data-id="{{ $expense->id }}">
                                                                            <i class="mdi mdi-eye"></i>
                                                                        </button>

                                                                        @if ($expense->receipts->receipt_type != 'Sin recibo')
                                                                            @if ($rol && tienePermiso($rol, 'Ingresos', 'reporte'))
                                                                                <div class="btn-group" role="group">
                                                                                    <button type="button"
                                                                                        class="btn btn-sm btn-success dropdown-toggle"
                                                                                        data-bs-toggle="dropdown">
                                                                                        <i class="mdi mdi-download"></i>
                                                                                    </button>
                                                                                    <ul class="dropdown-menu">
                                                                                        <li><a class="dropdown-item"
                                                                                                href="{{ asset('storage/sunat/pdf/' . $expense->name . '.pdf') }}"
                                                                                                download>PDF</a></li>
                                                                                        <li><a class="dropdown-item"
                                                                                                href="{{ asset('storage/sunat/xml/' . $expense->name . '.xml') }}"
                                                                                                download>XML</a></li>
                                                                                        <li><a class="dropdown-item"
                                                                                                href="{{ asset('storage/sunat/cdr/' . $expense->name . '.zip') }}"
                                                                                                download>CDR</a></li>
                                                                                    </ul>
                                                                                </div>
                                                                                <button type="button"
                                                                                    class="btn btn-sm btn-info btn-ver-respuesta"
                                                                                    data-respuesta="{{ htmlspecialchars($expense->receipts->respuesta) ?? '' }}"
                                                                                    title="Ver Respuesta SUNAT">
                                                                                    <i class="mdi mdi-check-circle"></i>
                                                                                </button>
                                                                            @endif
                                                                            @if (!$expense->receipts->anulado)
                                                                                @if ($rol && tienePermiso($rol, 'Ingresos', 'eliminar') && !$expense->receipts->creditNote)
                                                                                    <button type="button"
                                                                                        class="btn btn-sm btn-danger anularManualSalesButton"
                                                                                        data-id="{{ $expense->id }}"
                                                                                        data-documento="{{ $expense->receipts->receipt_type }}"
                                                                                        title="Anular">
                                                                                        <i class="mdi mdi-close-circle"></i>
                                                                                    </button>
                                                                                @endif  
                                                                            @endif
                                                                        @endif

                                                                        @if ($expense->receipts->receipt_type == 'Sin recibo')
                                                                            @if ($rol && tienePermiso($rol, 'Ingresos', 'editar'))
                                                                                <button type="button"
                                                                                    class="btn btn-sm btn-warning editManualSalesButton"
                                                                                    data-id="{{ $expense->id }}">
                                                                                    <i class="mdi mdi-pencil"></i>
                                                                                </button>
                                                                            @endif
                                                                            @if ($rol && tienePermiso($rol, 'Ingresos', 'eliminar'))
                                                                                <form
                                                                                    action="{{ route('ManualSales.destroy', $expense->id) }}"
                                                                                    method="POST" class="d-inline">
                                                                                    @csrf
                                                                                    @method('DELETE')
                                                                                    <button type="button"
                                                                                        class="btn btn-sm btn-danger deleteManualSalesButton">
                                                                                        <i class="mdi mdi-delete"></i>
                                                                                    </button>
                                                                                </form>
                                                                            @endif
                                                                            @if ($rol && tienePermiso($rol, 'Ingresos', 'reporte'))
                                                                                <button
                                                                                    class="btn btn-sm btn-secondary imprimir-btn"
                                                                                    data-target="contenedor-card-{{ $expense->id }}">
                                                                                    <i class="mdi mdi-printer"></i>
                                                                                </button>
                                                                            @endif
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <!-- Fila de detalles expandible -->
                                                            <tr class="details-row d-none"
                                                                id="details-{{ $expense->id }}">
                                                                <td colspan="6" class="p-0">
                                                                    <div class="bg-white border-top border-bottom"
                                                                        style="padding: 25px; border-left: 4px solid #007bff !important;">
                                                                        <div class="row">
                                                                            <!-- Sección de Productos -->
                                                                            <div class="col-12 col-lg-8 mb-4">
                                                                                <div class="card border"
                                                                                    style="border-radius: 8px; border-color: #e8f4f8 !important;">
                                                                                    <div class="card-header py-2"
                                                                                        style="border-radius: 8px 8px 0 0; background-color: #f1f8ff; border-bottom: 1px solid #e9ecef;">
                                                                                        <div
                                                                                            class="d-flex align-items-center">
                                                                                            <i class="mdi mdi-package-variant-closed me-2"
                                                                                                style="color: #0056b3;"></i>
                                                                                            <h6 class="mb-0 fw-bold"
                                                                                                style="color: #0056b3;">
                                                                                                Productos Vendidos</h6>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="card-body p-3">
                                                                                        <div class="table-responsive">
                                                                                            <table
                                                                                                class="table table-sm mb-0"
                                                                                                style="background: white;">
                                                                                                <thead
                                                                                                    style="background: #f8f9fa;">
                                                                                                    <tr>
                                                                                                        <th
                                                                                                            class="fw-bold text-dark border-bottom">
                                                                                                            Detalle</th>
                                                                                                        <th
                                                                                                            class="text-center fw-bold text-dark border-bottom">
                                                                                                            Cantidad</th>
                                                                                                        <th
                                                                                                            class="text-end fw-bold text-dark border-bottom">
                                                                                                            P. Unitario</th>
                                                                                                        <th
                                                                                                            class="text-end fw-bold text-dark border-bottom">
                                                                                                            Subtotal</th>
                                                                                                    </tr>
                                                                                                </thead>
                                                                                                <tbody>
                                                                                                    @foreach ($expense->receipts->manualSales as $manualSale)
                                                                                                        <tr
                                                                                                            style="border-bottom: 1px solid #e9ecef;">
                                                                                                            <td
                                                                                                                class="py-2">
                                                                                                                {{ $manualSale->detail }}
                                                                                                            </td>
                                                                                                            <td
                                                                                                                class="text-center py-2">
                                                                                                                <span
                                                                                                                    class="badge"
                                                                                                                    style="background-color: #e3f2fd; color: #1976d2; border: 1px solid #bbdefb;">{{ $manualSale->amount }}</span>
                                                                                                            </td>
                                                                                                            <td
                                                                                                                class="text-end py-2">
                                                                                                            S/{{ number_format($manualSale->unit_price, 2) }}
                                                                                                            </td>
                                                                                                            <td
                                                                                                                class="text-end fw-bold py-2 text-success">
                                                                                                                S/{{ number_format($manualSale->total_price, 2) }}
                                                                                                            </td>
                                                                                                        </tr>
                                                                                                    @endforeach
                                                                                                </tbody>
                                                                                            </table>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>

                                                                                <!-- Sección de Cuotas -->
                                                                                @if ($expense->receipts->payment_mode == 'credito' && $expense->receipts->cuotas->count() > 0)
                                                                                    <div class="card border mt-3"
                                                                                        style="border-radius: 8px; border-color: #fff3e0 !important;">
                                                                                        <div class="card-header py-2"
                                                                                            style="border-radius: 8px 8px 0 0; background-color: #fffbf0; border-bottom: 1px solid #e9ecef;">
                                                                                            <div
                                                                                                class="d-flex align-items-center">
                                                                                                <i class="mdi mdi-calendar-clock me-2"
                                                                                                    style="color: #f57c00;"></i>
                                                                                                <h6 class="mb-0 fw-bold"
                                                                                                    style="color: #f57c00;">
                                                                                                    Gestión de Cuotas</h6>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="card-body p-3">
                                                                                            <div class="table-responsive">
                                                                                                <table
                                                                                                    class="table table-sm mb-0"
                                                                                                    style="background: white;">
                                                                                                    <thead
                                                                                                        style="background: #fff3cd;">
                                                                                                        <tr>
                                                                                                            <th
                                                                                                                class="fw-bold text-dark border-bottom">
                                                                                                                #</th>
                                                                                                            <th
                                                                                                                class="fw-bold text-dark border-bottom">
                                                                                                                Vencimiento
                                                                                                            </th>
                                                                                                            <th
                                                                                                                class="text-end fw-bold text-dark border-bottom">
                                                                                                                Monto</th>
                                                                                                            <th
                                                                                                                class="fw-bold text-dark border-bottom">
                                                                                                                Estado</th>
                                                                                                            <th
                                                                                                                class="fw-bold text-dark border-bottom">
                                                                                                                Acción</th>
                                                                                                        </tr>
                                                                                                    </thead>
                                                                                                    <tbody>
                                                                                                        @foreach ($expense->receipts->cuotas as $cuota)
                                                                                                            <tr
                                                                                                                style="border-bottom: 1px solid #e9ecef;">
                                                                                                                <td
                                                                                                                    class="py-2">
                                                                                                                    {{ $cuota->numero_cuota }}
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    class="py-2">
                                                                                                                    {{ \Carbon\Carbon::parse($cuota->fecha_vencimiento)->format('d/m/Y') }}
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    class="text-end py-2 fw-bold">
                                                                                                                    S/{{ number_format($cuota->monto, 2) }}
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    class="py-2">
                                                                                                                    @if ($cuota->estado == 'pendiente')
                                                                                                                        <span
                                                                                                                            class="badge"
                                                                                                                            style="background-color: #fff3e0; color: #f57c00; border: 1px solid #ffcc80;">Pendiente</span>
                                                                                                                    @else
                                                                                                                        <span
                                                                                                                            class="badge"
                                                                                                                            style="background-color: #e8f5e8; color: #2e7d32; border: 1px solid #a5d6a7;">Pagado</span>
                                                                                                                    @endif
                                                                                                                </td>
                                                                                                                <td
                                                                                                                    class="py-2">
                                                                                                                    @if ($cuota->estado == 'pendiente')
                                                                                                                        <button
                                                                                                                            type="button"
                                                                                                                            class="btn btn-sm btn-success update-cuota-status"
                                                                                                                            data-cuota-id="{{ $cuota->id }}"
                                                                                                                            data-expense-id="{{ $expense->id }}"
                                                                                                                            title="Marcar como pagado">
                                                                                                                            <i
                                                                                                                                class="mdi mdi-check"></i>
                                                                                                                        </button>
                                                                                                                    @else
                                                                                                                        <button
                                                                                                                            type="button"
                                                                                                                            class="btn btn-sm btn-warning update-cuota-status"
                                                                                                                            data-cuota-id="{{ $cuota->id }}"
                                                                                                                            data-expense-id="{{ $expense->id }}"
                                                                                                                            title="Marcar como pendiente">
                                                                                                                            <i
                                                                                                                                class="mdi mdi-clock"></i>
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
                                                                                @endif
                                                                            </div>

                                                                            <!-- Sección de Información -->
                                                                            <div class="col-12 col-lg-4">
                                                                                <div class="card border"
                                                                                    style="border-radius: 8px; border-color: #e3f2fd !important;">
                                                                                    <div class="card-header py-2"
                                                                                        style="border-radius: 8px 8px 0 0; background-color: #f8f9fa; border-bottom: 1px solid #e9ecef;">
                                                                                        <div
                                                                                            class="d-flex align-items-center">
                                                                                            <i class="mdi mdi-information me-2"
                                                                                                style="color: #6c757d;"></i>
                                                                                            <h6 class="mb-0 fw-bold"
                                                                                                style="color: #495057;">
                                                                                                Información de Pago</h6>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="card-body p-3">
                                                                                        <div class="row g-2">
                                                                                            <div class="col-12">
                                                                                                <div class="d-flex justify-content-between align-items-center py-2"
                                                                                                    style="border-bottom: 1px solid #f1f3f4;">
                                                                                                    <span
                                                                                                        class="text-muted small">Método
                                                                                                        de pago:</span>
                                                                                                    <span
                                                                                                        class="fw-bold text-dark small">{{ $expense->receipts->payment_type }}</span>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-12">
                                                                                                <div class="d-flex justify-content-between align-items-center py-2"
                                                                                                    style="border-bottom: 1px solid #f1f3f4;">
                                                                                                    <span
                                                                                                        class="text-muted small">Modo
                                                                                                        de pago:</span>
                                                                                                    <span
                                                                                                        class="fw-bold text-dark small">{{ ucfirst($expense->receipts->payment_mode ?? 'contado') }}</span>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-12">
                                                                                                <div class="d-flex justify-content-between align-items-center py-2"
                                                                                                    style="border-bottom: 1px solid #f1f3f4;">
                                                                                                    <span
                                                                                                        class="text-muted small">Subtotal:</span>
                                                                                                    <span
                                                                                                        class="text-dark small">S/{{ number_format($expense->receipts->subtotal, 2) }}</span>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-12">
                                                                                                <div class="d-flex justify-content-between align-items-center py-2"
                                                                                                    style="border-bottom: 1px solid #f1f3f4;">
                                                                                                    <span
                                                                                                        class="text-muted small">IGV:</span>
                                                                                                    <span
                                                                                                        class="text-dark small">S/{{ number_format($expense->receipts->igv, 2) }}</span>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-12">
                                                                                                <div class="d-flex justify-content-between align-items-center py-2 mt-2"
                                                                                                    style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 6px; padding: 12px 15px !important; border: 1px solid #dee2e6;">
                                                                                                    <span
                                                                                                        class="fw-bold text-dark">TOTAL:</span>
                                                                                                    <span class="fw-bold"
                                                                                                        style="color: #198754; font-size: 1.1rem;">S/{{ number_format($expense->receipts->total, 2) }}</span>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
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


    @include('ManualSales.create')
    @extends('ManualSales.edit')
    @extends('ManualSales.tutoriales')
@endsection

@section('script')

  <script>
    document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.toggle-details').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var expenseId = btn.getAttribute('data-id');
            var detailsRow = document.getElementById('details-' + expenseId);
            if (detailsRow) {
                detailsRow.classList.toggle('d-none');
            }
        });
    });
});
  </script>


    <!-- Select2 y bloqueo de input number -->
    <script>
        $(document).ready(function() {
            $('#exampleModal-2').on('shown.bs.modal', function() {
                $('.js-example-basic-single').select2({
                    dropdownParent: $('#exampleModal-2')
                });

                $('#receipt_type_select').on('change', function() {
                    const selectedValue = $(this).val();
                    const input = $('#receipt_number_input');
                    const serieInput = $(
                        '#serie'); // Asegúrate de tener este input en tu formulario

                    if (selectedValue === 'Sin recibo') {
                        input.prop('disabled', true).val('');
                        if (serieInput.length) serieInput.val('');
                    } else {
                        input.prop('disabled', false);
                        if (serieInput.length) {
                            if (selectedValue === 'Boleta') {
                                serieInput.val('B001');
                                consultarSerieAjax();
                            } else if (selectedValue === 'Factura') {
                                serieInput.val('F001');
                                consultarSerieAjax();

                            } else {
                                serieInput.val('');

                            }
                        }
                    }
                });
            });

            function consultarSerieAjax() {
                const serie = $('#serie').val();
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
                    url: "{{ route('ManualSales.serie') }}",
                    type: "GET",
                    data: {
                        serie: serie
                    },
                    success: function(response) {
                        Swal.close();
                        $('#receipt_number_input').val(response.next_number);
                    },
                    error: function(xhr) {
                        Swal.close();
                        if (xhr.status === 404) {
                            Swal.fire({
                                icon: 'error',
                                title: 'No encontrado',
                                text: 'La serie ingresada no es válida o no se encontró.',
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Ocurrió un error al consultar la serie.',
                            });
                        }
                    }
                });
            }

            $('#editManualSalesModal').on('shown.bs.modal', function() {
                $('.js-example-basic-single').select2({
                    dropdownParent: $('#editManualSalesModal')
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

    <!--respuesta sunat-->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Delegación para soportar elementos agregados dinámicamente
            document.body.addEventListener('click', function(e) {
                const btn = e.target.closest('.btn-ver-respuesta');
                if (!btn) return;

                let raw = btn.getAttribute('data-respuesta');
                let respuesta = {};
                try {
                    // Si está doblemente escapado, primero decodifica HTML entities
                    if (raw) {
                        raw = raw.replace(/&quot;/g, '"');
                        respuesta = JSON.parse(raw);
                    }
                } catch (e) {
                    respuesta = {};
                }
                Swal.fire({
                    icon: 'success',
                    title: 'Respuesta SUNAT',
                    html: `
                    <table class="table">
                        <tr><th>ID</th><td>${respuesta.id ?? '-'}</td></tr>
                        <tr><th>CÓDIGO</th><td>${respuesta.code ?? '-'}</td></tr>
                        <tr><th>DESCRIPCIÓN</th><td>${respuesta.description ?? '-'}</td></tr>
                        <tr><th>NOTAS</th><td>${respuesta.notes ?? '-'}</td></tr>
                        <tr><th>REFERENCIA</th><td>${respuesta.reference ?? '-'}</td></tr>
                    </table>
                `,
                    confirmButtonText: 'OK'
                });
            });
        });
    </script>

<!-- Agregar/eliminar productos -->
    <script>
        document.getElementById('btn-agregar-producto').addEventListener('click', function(e) {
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
            <div class="col-6  col-lg-2">
                <div class="form-group">
                <label>Cantidad</label>
                <input type="number" class="form-control stock-input" name="amount[]" placeholder="cantidad" value="1">
                </div>
            </div>
              
            <div class="col-6  col-lg-2">
                <div class="form-group">
                <label>Precio unitario</label>
                <input type="number" class="form-control unit-price-input" name="unit_price[]" placeholder="precio unitario" step="0.01">
                </div>
            </div>
            <div class="col-6  col-lg-2">
                <div class="form-group">
                <label>Precio total</label>
                <input type="number" class="form-control total-price-input" name="total_price[]" placeholder="precio total" step="0.01" readonly>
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
        });

        // Calcular precio total automáticamente al ingresar cantidad o precio unitario
        document.getElementById('productos-container').addEventListener('input', function(e) {
            const fila = e.target.closest('.fila-producto');
            if (!fila) return;
            const cantidadInput = fila.querySelector('input[name="amount[]"]');
            const unitPriceInput = fila.querySelector('input[name="unit_price[]"]');
            const totalPriceInput = fila.querySelector('input[name="total_price[]"]');
            if (cantidadInput && unitPriceInput && totalPriceInput) {
                const cantidad = parseFloat(cantidadInput.value) || 0;
                const unitPrice = parseFloat(unitPriceInput.value) || 0;
                totalPriceInput.value = (cantidad * unitPrice).toFixed(2);
            }
        });

        document.getElementById('productos-container').addEventListener('click', function(e) {
            if (e.target.closest('.btn-eliminar')) {
                e.preventDefault();
                const fila = e.target.closest('.fila-producto');
                fila.remove();

                // Verificar si quedan productos y ocultar cuotas si es necesario
                verificarProductosParaCuotas();
            }
        });
    </script>

    <!-- Función para verificar productos y cuotas -->
    <script>
        function verificarProductosParaCuotas() {
            const productosExistentes = document.querySelectorAll('.fila-producto');
            const saleType = $('#sale_type').val();
            const cuotasSection = document.getElementById('cuotas-section');

            // Si no hay productos y está en modo crédito, ocultar cuotas y resetear tipo de venta
            if (productosExistentes.length === 0 && saleType === 'credito') {
                if (cuotasSection) {
                    cuotasSection.style.display = 'none';
                    // Limpiar cuotas
                    const cuotasContainer = document.getElementById('cuotas-container');
                    if (cuotasContainer) {
                        cuotasContainer.innerHTML = '';
                    }
                }

                // Mostrar mensaje informativo
                Swal.fire({
                    icon: 'info',
                    title: 'Cuotas ocultadas',
                    text: 'Se han ocultado las cuotas porque no hay productos en la venta.',
                    timer: 3000,
                    showConfirmButton: false
                });

                // Resetear el tipo de venta
                $('#sale_type').val('').trigger('change');
            }
        }
    </script>

    <!-- Agregar/eliminar productos en edición -->
    <script>
        document.getElementById('btn-edit-agregar-gasto').addEventListener('click', function(e) {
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
                        <input type="number" class="form-control unit-price-input" name="unit_price[]" placeholder="precio unitario" step="0.01">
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

            document.getElementById('edit_productos_container').appendChild(fila);
        });

        // Calcular precio total automáticamente al ingresar cantidad o precio unitario
        document.getElementById('edit_productos_container').addEventListener('input', function(e) {
            const fila = e.target.closest('.fila_producto_edit');
            if (!fila) return;
            const cantidadInput = fila.querySelector('input[name="amount[]"]');
            const unitPriceInput = fila.querySelector('input[name="unit_price[]"]');
            const totalPriceInput = fila.querySelector('input[name="total_price[]"]');
            if (cantidadInput && unitPriceInput && totalPriceInput) {
                const cantidad = parseFloat(cantidadInput.value) || 0;
                const unitPrice = parseFloat(unitPriceInput.value) || 0;
                totalPriceInput.value = (cantidad * unitPrice).toFixed(2);
            }
        });

        document.getElementById('edit_productos_container').addEventListener('click', function(e) {
            if (e.target.closest('.btn_eliminar_editar')) {
                e.preventDefault();
                const fila = e.target.closest('.fila_producto_edit');
                fila.remove();
            }
        });
    </script>

    <!-- Calcular total -->
    <script>
        // Calcular y mostrar el total automáticamente al cambiar cualquier precio total
        $(document).on('input', 'input[name="total_price[]"]', function() {
            let subtotal = 0;
            $('input[name="total_price[]"]').each(function() {
                const valor = parseFloat($(this).val());
                if (!isNaN(valor)) {
                    subtotal += valor;
                }
            });
            $('input[name="total"]').val(subtotal.toFixed(2));
        });

        // También recalcula el total cuando cambian cantidad o precio unitario
        $(document).on('input', 'input[name="amount[]"], input[name="unit_price[]"]', function() {
            let subtotal = 0;
            $('.fila-producto').each(function() {
                const cantidad = parseFloat($(this).find('input[name="amount[]"]').val()) || 0;
                const unitPrice = parseFloat($(this).find('input[name="unit_price[]"]').val()) || 0;
                const total = cantidad * unitPrice;
                $(this).find('input[name="total_price[]"]').val(total.toFixed(2));
                subtotal += total;
            });
            $('input[name="total"]').val(subtotal.toFixed(2));

            let $totales = 0;
            $('.fila_producto_edit').each(function() {
                const cantidad = parseFloat($(this).find('input[name="amount[]"]').val()) || 0;
                const unitPrice = parseFloat($(this).find('input[name="unit_price[]"]').val()) || 0;
                const total = cantidad * unitPrice;
                $(this).find('input[name="total_price[]"]').val(total.toFixed(2));
                $totales += total;
            });
            $('#edit_total').val($totales.toFixed(2));


        });
    </script>

    <!---- Validación de fecha y tipo de recibo ---->
    <script>
        $('#receipt_type_select').on('change', function() {
            const receiptType = $(this).val();

            if (receiptType === "Sin recibo") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Sin facturación electronica',
                    text: 'Este tipo de recibo no aplicara factura electronica.',
                });
            }
        });

        function validarFecha() {
            const fechaSeleccionadaStr = $("#date").val();
            if (!fechaSeleccionadaStr) return true;
            // Asegura formato YYYY-MM-DD
            const partes = fechaSeleccionadaStr.split('-');
            if (partes.length !== 3) return false;
            const fechaSeleccionada = new Date(partes[0], partes[1] - 1, partes[2]);
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0); // Ignora la hora
            const hace7dias = new Date(hoy);
            hace7dias.setDate(hoy.getDate() - 2);

            // Permite fechas hasta hoy, pero no futuras
            if (fechaSeleccionada < hace7dias || fechaSeleccionada > hoy) {
                Swal.fire({
                    icon: "error",
                    title: "Fecha fuera de rango",
                    text: "Solo puedes seleccionar una fecha dentro de los últimos 3 días y no una fecha futura.",
                    confirmButtonText: "Aceptar"
                });
                $("#date").val(""); // Limpia el campo de fecha
                return false;
            }
            return true;
        }

        // Llama a validarFecha() cuando se cambia la fecha
        $("#date").on("change", validarFecha);
    </script>

    <!-- Registrar venta manual -->
    <script>
        $(document).ready(function() {
            $("#createManualSalesForm").submit(function(e) {
                e.preventDefault();

                const receiptType = $("#receipt_type_select").val();
                const customerDni = $("#customer_dni").val();

                if (receiptType === "Factura") {
                    if (!customerDni || customerDni.length !== 11) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Cliente requerido',
                            text: 'Debe ingresar un RUC de 11 dígitos para generar factura.',
                        });
                        return;
                    }
                } else if (receiptType === "Boleta") {
                    if (!customerDni || customerDni.length < 8) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Cliente requerido',
                            text: 'Debe ingresar un DNI de 8 dígitos o RUC de 11 dígitos para generar boleta.',
                        });
                        return;
                    }
                }

                if (receiptType === "") {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tipo de recibo requerido',
                        text: 'Por favor, seleccione un tipo de recibo.',
                    });
                    return;
                }

                //direccion-info si no esta oculto y tiene direcciones pero no hay niuna seleccionada
                // Solo pedir dirección si el contenedor está visible y hay radios
                if (
                    $("#direccion-container").is(":visible") &&
                    $("input[name='direccion_seleccionada']").length > 0 &&
                    $("input[name='direccion_seleccionada']:checked").length === 0
                ) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Dirección requerida',
                        text: 'Por favor, seleccione una dirección para continuar.',
                    });
                    return;
                }

           
                
                // Validación de cuotas: suma debe ser igual al total
                if ($("#sale_type").val() === "credito" && $(".cuota-item").length > 0) {
                    let sumaCuotas = 0;
                    $(".cuota-item").each(function() {
                        const monto = parseFloat($(this).find('input[name="monto[]"]').val()) || 0;
                        sumaCuotas += monto;
                    });
                    const totalVenta = parseFloat($("#total").val()) || 0;
                    if (sumaCuotas < totalVenta) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Cuotas incompletas',
                            text: 'La suma de las cuotas es menor al total de la venta.',
                        });
                        return;
                    } else if (sumaCuotas > totalVenta) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Cuotas excedidas',
                            text: 'La suma de las cuotas excede el total de la venta.',
                        });
                        return;
                    }
                }

                Swal.fire({
                    title: '¿Desea guardar la venta?',
                    text: 'Verifique que todos los datos estén correctos antes de continuar.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, guardar',
                    cancelButtonText: 'No, revisar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const formData = new FormData($("#createManualSalesForm")[0]);
                        formData.append("date", $("#date").val());
                        formData.append("receipt_type", $("#receipt_type_select").val());
                        formData.append("number", $("#receipt_number_input").val());
                        formData.append("description", $("#description").val());
                        formData.append("payment_type", $("#payment_type").val());
                        formData.append("customer_dni", $("#customer_dni").val());
                        formData.append("total", $("#total").val());

                        $(".fila-producto").each(function(index) {
                            formData.append(`productos[${index}][detail]`, $(this).find(
                                'input[name="detail[]"]').val());
                            formData.append(`productos[${index}][amount]`, $(this).find(
                                'input[name="amount[]"]').val() ?? 1);
                            formData.append(`productos[${index}][unit_price]`, $(this).find(
                                'input[name="unit_price[]"]').val());
                            formData.append(`productos[${index}][total_price]`, $(this)
                                .find('input[name="total_price[]"]').val());
                        });

                        // Agregar las cuotas al FormData (solo si hay cuotas)
                        $(".cuota-item").each(function(index) {
                            formData.append(`cuotas[${index}][numero_cuota]`, $(this).find(
                                'input[name="numero_cuota[]"]').val());
                            formData.append(`cuotas[${index}][monto]`, $(this).find(
                                'input[name="monto[]"]').val());
                            formData.append(`cuotas[${index}][fecha_vencimiento]`, $(this)
                                .find(
                                    'input[name="fecha_vencimiento[]"]').val());
                            formData.append(`cuotas[${index}][estado]`, $(this).find(
                                'select[name="estado[]"]').val());
                        });

                        // Agregar modo de pago (al contado o al crédito)
                        formData.append("payment_mode", $("#sale_type").val());

                        formData.append("direccion", $(
                            "input[name='direccion_seleccionada']:checked").data(
                            "direccion") ?? '');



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
                            url: "{{ route('ManualSales.store') }}",
                            type: "POST",
                            data: formData,
                            contentType: false,
                            processData: false,
                            success: function(response) {
                                if (response.only_sale) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Éxito',
                                        text: response.message,
                                        width: 600,
                                        showConfirmButton: true
                                    }).then(() => {
                                        location.reload();
                                    });
                                    return;
                                }

                                const cdr = response.cdrResponse || {};
                                const id = cdr.id || '-';
                                const code = cdr.code !== undefined ? cdr.code : '-';
                                const description = cdr.description || '-';
                                const notes = cdr.notes && cdr.notes.length ? cdr.notes
                                    .join('<br>') : '-';
                                const reference = cdr.reference || '-';

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Éxito',
                                    html: `
                                        <div style="text-align:left;">
                                            <b style="font-size:1.1em;">Respuesta SUNAT:</b>
                                            <table class="table table-bordered mt-2" style="width:100%;font-size:1em;">
                                                <tr>
                                                    <th style="width:35%;">ID</th>
                                                    <td>${id}</td>
                                                </tr>
                                                <tr>
                                                    <th>Código</th>
                                                    <td>${code}</td>
                                                </tr>
                                                <tr>
                                                    <th>Descripción</th>
                                                    <td><span style="color:green;font-weight:bold;">${description}</span></td>
                                                </tr>
                                                <tr>
                                                    <th>Notas</th>
                                                    <td>${notes}</td>
                                                </tr>
                                                <tr>
                                                    <th>Referencia</th>
                                                    <td>${reference}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    `,
                                    width: 600,
                                    text: response.message,
                                    showConfirmButton: true,
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                if (xhr.status === 422) {
                                    let errors = xhr.responseJSON.errors;
                                    let errorMessage = "";

                                    $.each(errors, function(key, value) {
                                        errorMessage += value[0] + '<br>';
                                        $(`[data-error="${key}"]`).text(value[
                                            0]);
                                    });

                                    Swal.fire({
                                        icon: "warning",
                                        title: "advertencia",
                                        html: errorMessage,
                                        timer: 5000,
                                        showConfirmButton: true
                                    });
                                }                                 // ...existing code...
                                else {
                                    let msg = "Ocurrió un error inesperado.";
                                    if (xhr.responseJSON) {
                                        if (xhr.responseJSON.message && xhr.responseJSON.message.trim() !== "") {
                                            msg = xhr.responseJSON.message;
                                        } else if (typeof xhr.responseJSON === 'string' && xhr.responseJSON.trim() !== "") {
                                            msg = xhr.responseJSON;
                                        } else if (xhr.responseText && xhr.responseText.trim() !== "") {
                                            msg = xhr.responseText;
                                        }
                                    }
                                    Swal.fire({
                                        icon: "warning",
                                        title: "advertencia",
                                        html: `<div style="font-size:1.2em;">${msg}</div>`,
                                        timer: 5000,
                                        showConfirmButton: true
                                    });
                                }
                                // ...existing code...
                            }
                        });
                    }
                });
            });
        });
    </script>


    <!-- Mostrar datos para editar -->
    <script>
        $(document).on('click', '.editManualSalesButton', function() {
            var expenseId = $(this).data('id');
            $(".error-message").text("");

            $.ajax({
                url: '{{ route('ManualSales.show', '') }}/' + expenseId,
                type: "GET",
                success: function(response) {
                    $('#expense_id').val(response.id);
                    $('#edit_receipt_type').val(response.receipts.receipt_type);
                    $('#edit_number').val(response.receipts.number);
                    let fecha = response.date.trim();
                    $('#edit_date').val(fecha);
                    $('#edit_description').val(response.description);
                    $('#edit_payment_type').val(response.receipts.payment_type);
                    // ...en el success del AJAX de editar...
                    $('#edit_id_customer').val(response.receipts.id_customer);
                    $('#edit_total').val(response.receipts.total);

                    $('#edit_productos_container').empty();

                    response.receipts.manual_sales.forEach(function(producto, index) {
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
                                        <label>Precio Unitario</label>
                                        <input type="number" class="form-control stock-input" name="unit_price[]" placeholder="precio unitario" value="${producto.price_unit}">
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

                    $('#editManualSalesModal').modal('show');
                }
            });
        });
    </script>

    <!-- Editar venta manual -->
    <script>
        $(document).ready(function() {
            $("#editManualSalesForm").submit(function(e) {
                e.preventDefault();
                $(".error-message").text("");

                const expenseId = $("#expense_id").val();
                const formData = new FormData(this);

                formData.append("receipt_type", $("#edit_receipt_type").val());
                formData.append("number", $("#edit_number").val());
                formData.append("date", $("#edit_date").val());
                formData.append("description", $("#edit_description").val());
                formData.append("payment_type", $("#edit_payment_type").val());
                formData.append("id_customer", $("#edit_id_customer").val());
                formData.append("total", $("#edit_total").val());

                $("#edit_productos_container .fila_producto_edit").each(function(index) {
                    let detail = $(this).find('input[name="detail[]"]').val();
                    let amount = $(this).find('input[name="amount[]"]').val();
                    let unit_price = $(this).find('input[name="unit_price[]"]').val();
                    let total_price = $(this).find('input[name="total_price[]"]').val();

                    formData.append(`productos[${index}][detail]`, detail);
                    formData.append(`productos[${index}][amount]`, amount);
                    formData.append(`productos[${index}][unit_price]`, unit_price);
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
                    url: '{{ route('ManualSales.update', '') }}/' + expenseId,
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
                            $('#editManualSalesModal').modal('hide');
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

    <!-- Eliminar venta manual -->
    <script>
        $(document).on('click', '.deleteManualSalesButton', function(e) {
            e.preventDefault();
            let form = $(this).closest("form");
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción eliminara la venta y no se podrá deshacer.",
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

    <!-- Configurar la fecha -->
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

    <!-- Generar PDF individual -->
    <script>
        $(document).on('click', '.imprimir-btn', function() {
            const dataTarget = $(this).data('target');
            const expenseId = dataTarget.split('-').pop(); // Extrae el ID del data-target

            if (!expenseId) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo obtener el ID del recibo.'
                });
                return;
            }

            Swal.fire({
                title: '¿Generar PDF?',
                text: 'Se generará un PDF del recibo seleccionado.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, generar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Mostrar mensaje de carga
                    Swal.fire({
                        title: 'Generando PDF...',
                        text: 'Por favor, espera.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Crear un enlace para descargar el PDF
                    const url = `{{ route('ManualSales.receipt.pdf', ['id' => ':id']) }}`.replace(':id',
                        expenseId);

                    // Crear elemento de enlace temporal
                    const link = document.createElement('a');
                    link.href = url;
                    link.style.display = 'none';
                    document.body.appendChild(link);

                    // Simular clic para descargar
                    link.click();

                    // Limpiar
                    document.body.removeChild(link);

                    // Cerrar mensaje de carga después de un breve delay
                    setTimeout(() => {
                        Swal.close();
                        Swal.fire({
                            icon: 'success',
                            title: 'PDF Generado',
                            text: 'El PDF se está descargando.',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }, 1000);
                }
            });
        });
    </script>

    <!-- Script para manejar modales y funciones AJAX -->
    <script>
        $(document).ready(function() {
            // Toggle detalles básico para la página inicial
            $('.toggle-details').on('click', function(e) {
                e.preventDefault();

                const expenseId = $(this).data('id');
                const detailsRow = $(`#details-${expenseId}`);
                const icon = $(this).find('i');
                const button = $(this);

                if (detailsRow.hasClass('d-none')) {
                    // Mostrar detalles
                    detailsRow.removeClass('d-none');
                    icon.removeClass('mdi-eye').addClass('mdi-eye-off');
                    button.removeClass('btn-primary').addClass('btn-dark');
                    button.attr('title', 'Ocultar detalles');
                } else {
                    // Ocultar detalles
                    detailsRow.addClass('d-none');
                    icon.removeClass('mdi-eye-off').addClass('mdi-eye');
                    button.removeClass('btn-dark').addClass('btn-primary');
                    button.attr('title', 'Ver detalles');
                }
            });
        });
    </script>

    <!-- Actualizar estado de cuotas con AJAX -->
    
    <!-- Paginación y búsqueda -->
    <script>
        $(document).ready(function() {
            function fetchExpenses(url = "{{ route('ManualSales.content') }}") {
                let perPage = $('#datatable-length').val();
                let fechaInicio = $('#fecha-inicio').val();
                let fechaFin = $('#fecha-fin').val();
                let search = $('#search-input').val();
                let receiptType = $('#receipt_type').val();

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
                        search: search,
                        receipt_type: receiptType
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
            $('#receipt_type').on('change', function() {
                fetchExpenses();
            });

            $(document).on('click', '.pagination-link', function(e) {
                e.preventDefault();
                let url = $(this).attr('href');
                fetchExpenses(url);
            });


            window.canDelete = @json($rol && tienePermiso($rol, 'Ingresos', 'eliminar'));
            window.canEdit = @json($rol && tienePermiso($rol, 'Ingresos', 'editar'));
            window.canReport = @json($rol && tienePermiso($rol, 'Ingresos', 'reporte'));


            function renderExpenses(expenses) {
                let html = `<div class="col-12 p-0">
                    <div class="table-responsive">
                        <table class="table table-striped" id="manual-sales-table" style="--bs-table-striped-bg: rgba(0,0,0,.02);">
                            <thead class="table-light">
                                <tr>
                                    <th>Fecha</th>
                                    <th>Tipo/Número</th>
                                    <th>Cliente</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>`;

                (expenses.data || expenses).forEach(function(expense) {
                    let respuesta = expense.receipts?.respuesta ? expense.receipts
                        .respuesta.replace(/"/g, '&quot;') : '';

                    // Calcular cuotas pendientes
                    let cuotasPendientes = 0;
                    let cuotasPagadas = 0;
                    if (expense.receipts?.cuotas) {
                        expense.receipts.cuotas.forEach(function(cuota) {
                            if (cuota.estado === 'pendiente') {
                                cuotasPendientes++;
                            } else {
                                cuotasPagadas++;
                            }
                        });
                    }

                    // Productos HTML
                    let productosHtml = '';
                    if (expense.receipts?.manual_sales?.length) {
                        expense.receipts.manual_sales.forEach(function(manualSale) {
                            productosHtml += `
                                <tr style="border-bottom: 1px solid #e9ecef;">
                                    <td class="py-2">${manualSale.detail ?? '-'}</td>
                                    <td class="text-center py-2">
                                        <span class="badge" style="background-color: #e3f2fd; color: #1976d2; border: 1px solid #bbdefb;">${manualSale.amount}</span>
                                    </td>
                                    <td class="text-end py-2">S/${parseFloat(manualSale.unit_price || 0).toFixed(2)}</td>
                                    <td class="text-end fw-bold py-2 text-success">S/${parseFloat(manualSale.total_price || 0).toFixed(2)}</td>
                                </tr>
                            `;
                        });
                    } else {
                        productosHtml =
                            `<tr><td colspan="4" class="text-center text-muted">Sin productos</td></tr>`;
                    }

                    // Cuotas HTML
                    let cuotasHtml = '';
                    if (expense.receipts?.payment_mode === 'credito' && expense.receipts?.cuotas?.length >
                        0) {
                        expense.receipts.cuotas.forEach(function(cuota) {
                            const fechaVencimiento = new Date(cuota.fecha_vencimiento)
                                .toLocaleDateString('es-PE');
                            cuotasHtml += `
                                <tr style="border-bottom: 1px solid #e9ecef;">
                                    <td class="py-2">${cuota.numero_cuota}</td>
                                    <td class="py-2">${fechaVencimiento}</td>
                                    <td class="text-end py-2 fw-bold">S/${parseFloat(cuota.monto || 0).toFixed(2)}</td>
                                    <td class="py-2">
                                        ${cuota.estado === 'pendiente' 
                                            ? '<span class="badge" style="background-color: #fff3e0; color: #f57c00; border: 1px solid #ffcc80;">Pendiente</span>' 
                                            : '<span class="badge" style="background-color: #e8f5e8; color: #2e7d32; border: 1px solid #a5d6a7;">Pagado</span>'}
                                    </td>
                                    <td class="py-2">
                                        ${cuota.estado === 'pendiente' 
                                            ? `<button type="button" class="btn btn-sm btn-success update-cuota-status"
                                                            data-cuota-id="${cuota.id}" data-expense-id="${expense.id}"
                                                            title="Marcar como pagado">
                                                            <i class="mdi mdi-check"></i>
                                                           </button>`
                                            : `<button type="button" class="btn btn-sm btn-warning update-cuota-status"
                                                            data-cuota-id="${cuota.id}" data-expense-id="${expense.id}"
                                                            title="Marcar como pendiente">
                                                            <i class="mdi mdi-clock"></i>
                                                           </button>`}
                                    </td>
                                </tr>
                            `;
                        });
                    }

                    // Fila principal
                    html += `
                        <tr class="main-row" data-id="${expense.id}">
                            <td>${expense.date ?? ''}</td>
                            <td>
                                <div>
                                    <div class="fw-bold">${expense.receipts?.receipt_type ?? ''}</div>
                                    <small class="text-muted">${expense.receipts?.serie ?? ''}-${expense.receipts?.number ?? ''}</small>
                                    ${expense.receipts?.credit_note 
                                        ? `<br><span class="badge bg-danger">${expense.receipts?.credit_note?.recibo_anterior ? 'Anulado <span style="color: white;">' + expense.receipts.credit_note.recibo_anterior + '</span>' : 'Anulado'}</span>` 
                                        : ''}
                                </div>
                            </td>
                            <td>
                                <div>
                                    <div>${(expense.receipts?.customers?.name ?? 'Sin cliente').length > 50 ? (expense.receipts?.customers?.name ?? 'Sin cliente').substring(0, 50) + '...' : (expense.receipts?.customers?.name ?? 'Sin cliente')}</div>
                                    <small class="text-muted">${expense.receipts?.customers?.dni ?? ''}</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-success">S/${parseFloat(expense.receipts?.total || 0).toFixed(2)}</span>
                            </td>
                            <td>
                                ${expense.receipts?.payment_mode === 'credito' 
                                    ? (cuotasPendientes > 0 
                                        ? `<span class="badge bg-warning">${cuotasPendientes} Pendientes</span>`
                                        : '<span class="badge bg-success">Pagado</span>')
                                    : '<span class="badge bg-success">Al Contado</span>'}
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-primary toggle-details" data-id="${expense.id}">
                                        <i class="mdi mdi-eye"></i>
                                    </button>
                                    
                                    ${expense.receipts?.receipt_type !== 'Sin recibo' ? `
                                                    ${window.canReport ? `
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-success dropdown-toggle" data-bs-toggle="dropdown">
                                                    <i class="mdi mdi-download"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="{{ asset('storage/sunat/pdf') }}/${expense.name ?? ''}.pdf" download>PDF</a></li>
                                                    <li><a class="dropdown-item" href="{{ asset('storage/sunat/xml') }}/${expense.name ?? ''}.xml" download>XML</a></li>
                                                    <li><a class="dropdown-item" href="{{ asset('storage/sunat/cdr') }}/${expense.name ?? ''}.zip" download>CDR</a></li>
                                                </ul>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-info btn-ver-respuesta"
                                                data-respuesta="${respuesta}" title="Ver Respuesta SUNAT">
                                                <i class="mdi mdi-check-circle"></i>
                                            </button>
                                        ` : ''}
                                        
                                        ${!expense.receipts.anulado ? `
                                            ${!expense.receipts?.credit_note && window.canDelete ? `
                                                <button type="button" class="btn btn-sm btn-danger anularManualSalesButton"
                                                    data-id="${expense.id}" data-documento="${expense.receipts?.receipt_type}" title="Anular">
                                                    <i class="mdi mdi-close-circle"></i>
                                                </button>
                                            ` : ''}
                                        ` : ''}
                                                ` : `
                                                    ${window.canEdit ? `
                                            <button type="button" class="btn btn-sm btn-warning editManualSalesButton"
                                                data-id="${expense.id}">
                                                <i class="mdi mdi-pencil"></i>
                                            </button>
                                        ` : ''}
                                                    ${window.canDelete ? `
                                            <form action="{{ route('ManualSales.destroy', '') }}/${expense.id}" method="POST" class="deleteManualSalesForm" style="display:inline;">
                                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                <input type="hidden" name="_method" value="DELETE">
                                                <button type="button" class="btn btn-sm btn-danger deleteManualSalesButton">
                                                    <i class="mdi mdi-delete"></i>
                                                </button>
                                            </form>
                                        ` : ''}
                                                    ${window.canReport ? `
                                            <button class="btn btn-sm btn-secondary imprimir-btn"
                                                data-target="contenedor-card-${expense.id}">
                                                <i class="mdi mdi-printer"></i>
                                            </button>
                                        ` : ''}
                                                `}
                                </div>
                            </td>
                        </tr>
                        <!-- Fila de detalles expandible -->
                        <tr class="details-row d-none" id="details-${expense.id}">
                            <td colspan="6" class="p-0">
                                <div class="bg-white border-top border-bottom" style="padding: 25px; border-left: 4px solid #007bff !important;">
                                    <div class="row">
                                        <!-- Sección de Productos -->
                                        <div class="col-12 col-lg-8 mb-4">
                                            <div class="card border" style="border-radius: 8px; border-color: #e8f4f8 !important;">
                                                <div class="card-header py-2" style="border-radius: 8px 8px 0 0; background-color: #f1f8ff; border-bottom: 1px solid #e9ecef;">
                                                    <div class="d-flex align-items-center">
                                                        <i class="mdi mdi-package-variant-closed me-2" style="color: #0056b3;"></i>
                                                        <h6 class="mb-0 fw-bold" style="color: #0056b3;">Productos Vendidos</h6>
                                                    </div>
                                                </div>
                                                <div class="card-body p-3">
                                                    <div class="table-responsive">
                                                        <table class="table table-sm mb-0" style="background: white;">
                                                            <thead style="background: #f8f9fa;">
                                                                <tr>
                                                                    <th class="fw-bold text-dark border-bottom">Detalle</th>
                                                                    <th class="text-center fw-bold text-dark border-bottom">Cantidad</th>
                                                                    <th class="text-end fw-bold text-dark border-bottom">P. Unitario</th>
                                                                    <th class="text-end fw-bold text-dark border-bottom">Subtotal</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                ${productosHtml}
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Sección de Cuotas -->
                                            ${expense.receipts?.payment_mode === 'credito' && expense.receipts?.cuotas?.length > 0 ? `
                                                    <div class="card border mt-3" style="border-radius: 8px; border-color: #fff3e0 !important;">
                                                        <div class="card-header py-2" style="border-radius: 8px 8px 0 0; background-color: #fffbf0; border-bottom: 1px solid #e9ecef;">
                                                            <div class="d-flex align-items-center">
                                                                <i class="mdi mdi-calendar-clock me-2" style="color: #f57c00;"></i>
                                                                <h6 class="mb-0 fw-bold" style="color: #f57c00;">Gestión de Cuotas</h6>
                                                            </div>
                                                        </div>
                                                        <div class="card-body p-3">
                                                            <div class="table-responsive">
                                                                <table class="table table-sm mb-0" style="background: white;">
                                                                    <thead style="background: #fff3cd;">
                                                                        <tr>
                                                                            <th class="fw-bold text-dark border-bottom">#</th>
                                                                            <th class="fw-bold text-dark border-bottom">Vencimiento</th>
                                                                            <th class="text-end fw-bold text-dark border-bottom">Monto</th>
                                                                            <th class="fw-bold text-dark border-bottom">Estado</th>
                                                                            <th class="fw-bold text-dark border-bottom">Acciones</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        ${cuotasHtml}
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                ` : ''}
                                        </div>

                                        <!-- Sección de Información -->
                                        <div class="col-12 col-lg-4">
                                            <div class="card border" style="border-radius: 8px; border-color: #e3f2fd !important;">
                                                <div class="card-header py-2" style="border-radius: 8px 8px 0 0; background-color: #f8f9fa; border-bottom: 1px solid #e9ecef;">
                                                    <div class="d-flex align-items-center">
                                                        <i class="mdi mdi-information me-2" style="color: #6c757d;"></i>
                                                        <h6 class="mb-0 fw-bold" style="color: #495057;">Información de Pago</h6>
                                                    </div>
                                                </div>
                                                <div class="card-body p-3">
                                                    <div class="row g-2">
                                                        <div class="col-12">
                                                            <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #f1f3f4;">
                                                                <span class="text-muted small">Método de pago:</span>
                                                                <span class="fw-bold text-dark small">${expense.receipts?.payment_type ?? '-'}</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #f1f3f4;">
                                                                <span class="text-muted small">Modo de pago:</span>
                                                                <span class="fw-bold text-dark small">${expense.receipts?.payment_mode ? expense.receipts.payment_mode.charAt(0).toUpperCase() + expense.receipts.payment_mode.slice(1) : 'Contado'}</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #f1f3f4;">
                                                                <span class="text-muted small">Subtotal:</span>
                                                                <span class="text-dark small">S/${parseFloat(expense.receipts?.subtotal || 0).toFixed(2)}</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="d-flex justify-content-between align-items-center py-2" style="border-bottom: 1px solid #f1f3f4;">
                                                                <span class="text-muted small">IGV:</span>
                                                                <span class="text-dark small">S/${parseFloat(expense.receipts?.igv || 0).toFixed(2)}</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="d-flex justify-content-between align-items-center py-2 mt-2" 
                                                                 style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 6px; padding: 12px 15px !important; border: 1px solid #dee2e6;">
                                                                <span class="fw-bold text-dark">TOTAL:</span>
                                                                <span class="fw-bold" style="color: #198754; font-size: 1.1rem;">S/${parseFloat(expense.receipts?.total || 0).toFixed(2)}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    `;
                });

                html += `</tbody></table></div></div>`;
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
                            html +=
                                `<li class="page-item disabled"><span class="page-link">${link.label}</span></li>`;
                        }
                    });
                    html += `</ul>`;
                }
                $('#pagination-container').html(html);
            }

            // fetchExpenses(); // Descomenta si quieres cargar por AJAX al inicio

            // Manejar clics en la paginación
            $(document).on('click', '.pagination-link', function(e) {
                e.preventDefault();

                const url = $(this).attr('href');
                const urlParams = new URL(url).searchParams;
                const page = urlParams.get('page');

                if (page) {
                    fetchExpenses(page);
                }
            });

            // Función mejorada fetchExpenses con soporte para paginación
            function fetchExpenses(page = 1) {
                const formData = {
                    per_page: $('#datatable-length').val(),
                    fecha_inicio: $('#fecha-inicio').val(),
                    fecha_fin: $('#fecha-fin').val(),
                    search: $('#search-input').val(),
                    receipt_type: $('#receipt_type').val(),
                    page: page
                };

                $.ajax({
                    url: "{{ route('ManualSales.content') }}",
                    type: "GET",
                    data: formData,
                    beforeSend: function() {
                        // Mostrar indicador de carga
                        $('#expenses-list').html(`
                            <div class="text-center py-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Cargando...</span>
                                </div>
                                <p class="mt-2 text-muted">Cargando datos...</p>
                            </div>
                        `);
                    },
                    success: function(response) {
                        renderExpenses(response.expenses.data || response.expenses);
                        renderPagination(response.expenses);
                    },
                    error: function(xhr) {
                        console.error('Error:', xhr);
                        $('#expenses-list').html(`
                            <div class="alert alert-danger">
                                <i class="mdi mdi-alert-circle"></i>
                                Error al cargar los datos. Por favor, intenta de nuevo.
                            </div>
                        `);
                    }
                });
            }

            // Event listeners para filtros
            $('#datatable-length, #receipt_type').on('change', function() {
                fetchExpenses(1); // Resetear a página 1 cuando cambian filtros
            });

            $('#search-input').on('input', debounce(function() {
                fetchExpenses(1); // Resetear a página 1 cuando cambia búsqueda
            }, 500));

            $('#fecha-inicio, #fecha-fin').on('change', function() {
                fetchExpenses(1); // Resetear a página 1 cuando cambian fechas
            });

            // Función debounce para evitar muchas llamadas AJAX
            function debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            // Manejar actualización de estado de cuotas
            $(document).on('click', '.update-cuota-status', function(e) {
                e.preventDefault();

                const button = $(this);
                const cuotaId = button.data('cuota-id');
                // Determinar el estado actual y el nuevo estado
                const currentStatus = button.hasClass('btn-success') ? 'pendiente' : 'pagado';
                const newStatus = currentStatus === 'pendiente' ? 'pagado' : 'pendiente';

                // Confirmar acción
                Swal.fire({
                    title: '¿Estás seguro?',
                    text: `¿Quieres marcar la cuota como ${newStatus}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sí, cambiar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        updateCuotaStatus(cuotaId, newStatus, button);
                    }
                });
            });

            // Función para actualizar estado de cuota
            function updateCuotaStatus(cuotaId, newStatus, button) {
                $.ajax({
                    url: "{{ route('ManualSales.updateCuotaStatus') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        cuota_id: cuotaId,
                        estado: newStatus
                    },
                    beforeSend: function() {
                        button.prop('disabled', true);
                        button.html('<i class="mdi mdi-loading mdi-spin"></i>');
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Estado actualizado',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });

                            // Recargar la página actual manteniendo filtros
                            const currentPage = $('.pagination .page-item.active .page-link').text() ||
                                1;
                            fetchExpenses(currentPage);
                        } else {
                            throw new Error(response.message);
                        }
                    },
                    error: function(xhr) {
                        console.error('Error:', xhr);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'No se pudo actualizar el estado de la cuota'
                        });
                    },
                    complete: function() {
                        button.prop('disabled', false);
                        button.html('<i class="mdi mdi-check"></i>');
                    }
                });
            }

            // Toggle detalles mejorado
            $(document).on('click', '.toggle-details', function(e) {
                e.preventDefault();

                const expenseId = $(this).data('id');
                const detailsRow = $(`#details-${expenseId}`);
                const icon = $(this).find('i');
                const button = $(this);

                console.log('Toggle clicked for expense:', expenseId); // Debug
                console.log('Details row found:', detailsRow.length); // Debug

                if (detailsRow.hasClass('d-none')) {
                    // Mostrar detalles
                    detailsRow.removeClass('d-none');
                    icon.removeClass('mdi-eye').addClass('mdi-eye-off');
                    button.removeClass('btn-primary').addClass('btn-dark');
                    button.attr('title', 'Ocultar detalles');
                } else {
                    // Ocultar detalles
                    detailsRow.addClass('d-none');
                    icon.removeClass('mdi-eye-off').addClass('mdi-eye');
                    button.removeClass('btn-dark').addClass('btn-primary');
                    button.attr('title', 'Ver detalles');
                }
            });

        });
    </script>
    <!-- Modal para crear cliente -->
    <script>
        function abrirModalCliente() {
            var modal = new bootstrap.Modal(document.getElementById('modalCreateCustomerManualSales'), {
                backdrop: 'static',
                keyboard: false
            });
            modal.show();
        }
    </script>

    <!-- Script para consultar DNI -->
    <script>
        $(document).ready(function() {
            $('#consultDNI').on('click', function() {
                const dni = $('#dni').val();
                $(".error-message").text("");

                if (!dni) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'DNI/RUC requerido',
                        text: 'Por favor, ingresa un DNI o RUC válido.',
                    });
                    return;
                }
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
                            $('#name').val((data.nombres || '') + ' ' + (data.apellidoPaterno ||
                                '') + ' ' + (data.apellidoMaterno || ''));
                            $('#phone').val('');
                            // Limpia campos de RUC
                            $('#direccion').val('');
                            $('#estado').val('');
                            $('#condicion').val('');
                            $('#departamento').val('');
                            $('#provincia').val('');
                            $('#distrito').val('');
                            $('#tipodocumento').val(data.tipoDocumento || '');
                        } else if (dni.length > 8) {
                            // Es RUC
                            const data = response.rucData;
                            $('#name').val(data.razonSocial || ''); // Razón social en nombre
                            $('#phone').val(''); // Teléfono vacío
                            $('#direccion').val(data.direccion || '');
                            $('#estado').val(data.estado || '');
                            $('#condicion').val(data.condicion || '');
                            $('#departamento').val(data.departamento || '');
                            $('#provincia').val(data.provincia || '');
                            $('#distrito').val(data.distrito || '');
                            $('#tipodocumento').val(data.tipoDocumento || '');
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

    <!-- Script para registrar cliente -->
    <script>
        $(document).ready(function() {
            $("#createCustomerForm").submit(function(e) {
                e.preventDefault();
                $(".error-message").text("");
                const receiptType = $("#receipt_type_select").val();
                const dni = $("#dni").val();

                if (!receiptType) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tipo de recibo requerido',
                        text: 'Primero elige si es Boleta, Factura o Sin recibo.',
                    });
                    return;
                }

                if (receiptType === "Factura" || receiptType === "Boleta") {
                    if (!dni || dni.length < 8 || isNaN(dni)) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'DNI inválido',
                            text: 'Debe ingresar al menos 8 números para el DNI 0 11 para el ruc.',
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
                            timer: 1500,
                            showConfirmButton: false
                        });

                        // Cierra el modal de cliente
                        $('#modalCreateCustomerManualSales').modal('hide');
                        // Limpia el formulario
                        $('#createCustomerForm')[0].reset();

                        // Actualiza el select de clientes
                        let $select = $('#id_customer');
                        $select.empty();
                        $select.append('<option value="">Seleccione un cliente</option>');
                        response.customers.forEach(function(cliente) {
                            $select.append(
                                `<option value="${cliente.id}"  data-dni="${cliente.dni}">${response.cliente.id == cliente.id ? ' selected' : ''}>${cliente.name} (${cliente.dni ?? ''})</option>`
                            );
                        });
                        $select.val(response.cliente.id).trigger('change'); // Si usas select2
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


    <!--anular facturacion ajax-->
    <script>
        $(document).on('click', '.anularManualSalesButton', function() {
            const id = $(this).data('id');
            const documento = $(this).data('documento');

            // Determinar la serie según el tipo de documento
            let serieDefault = '';
            if (documento === 'Factura') {
                serieDefault = 'FC01';
            } else if (documento === 'Boleta') {
                serieDefault = 'BC01';
            }

            // Variable para controlar si el correlativo ya se cargó
            let correlativoLoaded = false;

            // Mostrar formulario con serie y correlativo
            Swal.fire({
                title: 'Datos para Nota de Crédito',
                html: `
                    <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                        <div style="flex: 1;">
                            <label for="serie" style="display: block; margin-bottom: 5px; font-weight: bold;">Serie:</label>
                            <input type="text" id="serie" class="swal2-input" value="${serieDefault}" readonly style="margin: 0; width: 100%;">
                        </div>
                        <div style="flex: 1;">
                            <label for="correlativo" style="display: block; margin-bottom: 5px; font-weight: bold;">Correlativo:</label>
                            <input type="number" id="correlativo" class="swal2-input" placeholder="Cargando..." readonly style="margin: 0; width: 100%;">
                        </div>
                    </div>
                    <div id="loading-message" style="text-align: center; margin-top: 10px;">
                        <small style="color: #6c757d;">Obteniendo siguiente correlativo...</small>
                    </div>
                `,
                width: 500,
                showCancelButton: true,
                confirmButtonText: 'Continuar con anulación',
                cancelButtonText: 'Cancelar',
                allowOutsideClick: false,
                focusConfirm: false, // Evita que el foco vaya al botón confirmar
                didOpen: () => {
                    // Hacer petición AJAX para obtener el siguiente correlativo
                    $.ajax({
                        url: "{{ route('ManualSales.consultarCorrelativo') }}",
                        type: "POST",
                        data: {
                            serie: serieDefault,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            console.log('Respuesta del servidor:', response); // Debug
                            $('#correlativo').val(response.next_number);
                            $('#correlativo').prop('readonly', false);
                            $('#loading-message').hide();
                            correlativoLoaded = true;

                            // Cambiar el placeholder para indicar que ya está listo
                            $('#correlativo').attr('placeholder', 'Ingrese el correlativo');
                        },
                        error: function(xhr) {
                            console.error('Error AJAX:', xhr); // Debug
                            $('#correlativo').val('1');
                            $('#correlativo').prop('readonly', false);
                            $('#loading-message').html(
                                '<small style="color: #ffc107;">Error al obtener correlativo. Se asignó el valor 1.</small>'
                            );
                            correlativoLoaded = true;
                        }
                    });
                },
                preConfirm: () => {
                    // Verificar si el correlativo se ha cargado
                    if (!correlativoLoaded) {
                        Swal.showValidationMessage('Espere a que se cargue el correlativo...');
                        return false;
                    }

                    // Usar querySelector en lugar de getElementById para mayor compatibilidad
                    const serieElement = Swal.getPopup().querySelector('#serie');
                    const correlativoElement = Swal.getPopup().querySelector('#correlativo');

                    const serie = serieElement ? serieElement.value.trim() : '';
                    const correlativo = correlativoElement ? correlativoElement.value.trim() : '';

                    console.log('Debug - Serie encontrada:', serie); // Debug
                    console.log('Debug - Correlativo encontrado:', correlativo); // Debug
                    console.log('Debug - Elemento serie:', serieElement); // Debug
                    console.log('Debug - Elemento correlativo:', correlativoElement); // Debug

                    if (!serie) {
                        Swal.showValidationMessage('La serie es obligatoria');
                        return false;
                    }

                    if (!correlativo) {
                        Swal.showValidationMessage('El correlativo es obligatorio');
                        return false;
                    }

                    if (isNaN(correlativo) || parseInt(correlativo) < 1) {
                        Swal.showValidationMessage('El correlativo debe ser un número mayor a 0');
                        return false;
                    }

                    return {
                        serie: serie,
                        correlativo: parseInt(correlativo)
                    };
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Mostrar confirmación final
                    Swal.fire({
                        title: '¿Estás seguro?',
                        html: `
                            <p>Se generará una nota de crédito con:</p>
                            <p><strong>Serie:</strong> ${result.value.serie}</p>
                            <p><strong>Correlativo:</strong> ${result.value.correlativo}</p>
                            <p style="color: #dc3545;">Esta acción no se puede deshacer.</p>
                        `,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, anular',
                        cancelButtonText: 'No, cancelar'
                    }).then((finalResult) => {
                        if (finalResult.isConfirmed) {
                            // Mostrar loading
                            Swal.fire({
                                title: 'Anulando...',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            // Realizar la anulación
                            $.ajax({
                                url: "{{ route('ManualSales.anular') }}",
                                type: "POST",
                                data: {
                                    id: id,
                                    serie: result.value.serie,
                                    correlativo: result.value.correlativo,
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    const cdr = response.cdrResponse || {};
                                    const responseId = cdr.id || '';
                                    const code = cdr.code || '';
                                    const description = cdr.description || '';
                                    const notes = cdr.notes || '';
                                    const reference = cdr.reference || '';

                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Éxito',
                                        html: `
                                            <div style="text-align:left;">
                                                <b style="font-size:1.1em;">Respuesta SUNAT:</b>
                                                <table class="table table-bordered mt-2" style="width:100%;font-size:1em;">
                                                    <tr>
                                                        <th style="width:35%;">ID</th>
                                                        <td>${responseId}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Código</th>
                                                        <td>${code}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Descripción</th>
                                                        <td><span style="color:green;font-weight:bold;">${description}</span></td>
                                                    </tr>
                                                    <tr>
                                                        <th>Notas</th>
                                                        <td>${notes}</td>
                                                    </tr>
                                                    <tr>
                                                        <th>Referencia</th>
                                                        <td>${reference}</td>
                                                    </tr>
                                                </table>
                                            </div>
                                        `,
                                        width: 600,
                                        showConfirmButton: true,
                                        confirmButtonText: 'Aceptar'
                                    }).then(() => {
                                        location.reload();
                                    });
                                },
                                error: function(xhr) {
                                    console.error('Error en anulación:',
                                        xhr); // Para debug
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: xhr.responseJSON?.message ||
                                            'Ocurrió un error al anular la venta.'
                                    });
                                }
                            });
                        }
                    });
                }
            });
        });
    </script>

    <!-- Scripts de Exportación -->
    <script>
        // Captura de pantalla
        document.getElementById('export-screenshot').addEventListener('click', function() {
            const element = document.getElementById('manual-sales-table');
            if (!element) {
                Swal.fire('Error', 'No se encontró el contenido para capturar', 'error');
                return;
            }

            // Expandir todas las filas de detalles temporalmente para la captura
            const detailsRows = element.querySelectorAll('.details-row');
            const originalStates = [];

            detailsRows.forEach((row, index) => {
                originalStates[index] = row.classList.contains('d-none');
                if (originalStates[index]) {
                    row.classList.remove('d-none');
                }
            });

            Swal.fire({
                title: 'Generando captura...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Pequeño delay para que se expandan completamente
            setTimeout(() => {
                html2canvas(element, {
                    scale: 2,
                    useCORS: true,
                    allowTaint: true,
                    backgroundColor: '#ffffff',
                    height: element.scrollHeight,
                    windowHeight: element.scrollHeight
                }).then(canvas => {
                    // Restaurar estados originales
                    detailsRows.forEach((row, index) => {
                        if (originalStates[index]) {
                            row.classList.add('d-none');
                        }
                    });

                    Swal.close();

                    // Crear enlace de descarga
                    const link = document.createElement('a');
                    link.download = `ventas_manuales_${new Date().toISOString().split('T')[0]}.png`;
                    link.href = canvas.toDataURL();
                    link.click();
                }).catch(error => {
                    console.error('Error al generar la captura:', error);

                    // Restaurar estados originales en caso de error
                    detailsRows.forEach((row, index) => {
                        if (originalStates[index]) {
                            row.classList.add('d-none');
                        }
                    });

                    Swal.fire('Error', 'No se pudo generar la captura de pantalla', 'error');
                });
            }, 500);
        });
    </script>

    <script>
        // Función para obtener los parámetros actuales de los filtros
        function getCurrentFilters() {
            return {
                search: $('#search-input').val(),
                fecha_inicio: $('#fecha-inicio').val(),
                fecha_fin: $('#fecha-fin').val()
            };
        }

        // Exportar a Excel
        $('#export-excel').on('click', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Exportando...',
                text: 'Generando archivo Excel, por favor espera...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const filters = getCurrentFilters();
            const params = new URLSearchParams(filters).toString();

            window.location.href = `{{ route('ManualSales.export.csv') }}?${params}`;

            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: '¡Exportación completada!',
                    text: 'El archivo Excel ha sido descargado.',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 2000);
        });

        // Exportar a CSV
        $('#export-csv').on('click', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Exportando...',
                text: 'Generando archivo CSV, por favor espera...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const filters = getCurrentFilters();
            const params = new URLSearchParams(filters).toString();

            window.location.href = `{{ route('ManualSales.export.csv') }}?${params}`;

            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: '¡Exportación completada!',
                    text: 'El archivo CSV ha sido descargado.',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 2000);
        });

        // Exportar a PDF
        $('#export-pdf').on('click', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Generando PDF...',
                text: 'Creando documento PDF, por favor espera...',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const filters = getCurrentFilters();
            const params = new URLSearchParams(filters).toString();

            window.location.href = `{{ route('ManualSales.export.pdf') }}?${params}`;

            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: '¡PDF generado!',
                    text: 'El archivo PDF ha sido descargado.',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 2000);
        });
    </script>

    <!-- CDN para html2canvas -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
@endsection
