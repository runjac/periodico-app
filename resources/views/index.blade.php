@extends('include.template')

@section('content')
    <style>
        .card-border-usuarios {
            border-left: 5px solid #a259f7 !important;
        }

        .card-border-proveedores {
            border-left: 5px solid #14c8b0 !important;
        }

        .card-border-productos {
            border-left: 5px solid #ff9800 !important;
        }

        .card-border-clientes {
            border-left: 5px solid #2196f3 !important;
        }
    </style>
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="page-title mb-0">
                <span class="page-title-icon bg-gradient-info text-white me-2">
                    <i class="mdi mdi-home"></i>
                </span> Dashboard
            </h3>
           
        </div>
        <!-- Filtro por fechas -->
        <form id="formFechas" method="GET" action="{{ route('admin.index') }}" class="row g-2 align-items-center mt-3">
            <div class="col-auto">
                <label for="fecha_inicio" class="form-label mb-0">Inicio:</label>
                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio"
                    value="{{ request('fecha_inicio') }}">
            </div>
            <div class="col-auto">
                <label for="fecha_fin" class="form-label mb-0">Fin:</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin"
                    value="{{ request('fecha_fin') }}">
            </div>
            <div class="col-auto">
                <button type="button" id="btnFiltrarFechas" class="btn btn-primary">Filtrar</button>
            </div>
            <div class="col-auto">
                <button type="button" id="btnCapturaPantalla" class="btn btn-info">
                    <i class="mdi mdi-camera"></i> Capturar pantalla
                </button>
            </div>
        </form>
    </div>

    <div class="captura">
        <div class="row">
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="card h-100 border-0 card-border-usuarios bs-1 shadow">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-1 fw-bold">Usuarios</p>
                            <h2 class="mb-0 fw-bold">{{ $totaluser }}</h2>
                            <small class="text-muted">total de usuarios</small>
                        </div>
                        <span class="d-flex align-items-center justify-content-center rounded-circle"
                            style="background: #a259f7; width: 48px; height: 48px;">
                            <i class="mdi mdi-account text-white" style="font-size: 2rem;"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="card h-100 border-0 card-border-proveedores shadow">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-1 fw-bold">Proveedores</p>
                            <h2 class="mb-0 fw-bold">{{ $totalsupplier }}</h2>
                            <small class="text-muted">total de proveedores</small>
                        </div>
                        <span class="d-flex align-items-center justify-content-center rounded-circle"
                            style="background: #14c8b0; width: 48px; height: 48px;">
                            <i class="mdi mdi-account-multiple text-white" style="font-size: 2rem;"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="card h-100 border-0 card-border-productos shadow">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-1 fw-bold">Productos</p>
                            <h2 class="mb-0 fw-bold">{{ $totalproducto }}</h2>
                            <small class="text-muted">total de productos</small>
                        </div>
                        <span class="d-flex align-items-center justify-content-center rounded-circle"
                            style="background: #ff9800; width: 48px; height: 48px;">
                            <i class="mdi mdi-cube text-white" style="font-size: 2rem;"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3 mb-4">
                <div class="card h-100 border-0 card-border-clientes shadow">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-1 fw-bold">Clientes</p>
                            <h2 class="mb-0 fw-bold">{{ $totalcustomer }}</h2>
                            <small class="text-muted">total de clientes</small>
                        </div>
                        <span class="d-flex align-items-center justify-content-center rounded-circle"
                            style="background: #2196f3; width: 48px; height: 48px;">
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjetas de métricas del mes actual -->
        <div class="row">
            <div class="col-12 col-md-6 col-lg-3 mb-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted mb-2"><i class="mdi mdi-cash text-success me-1"></i> Ingresos</h6>
                        <h2 class="fw-bold text-success">S/{{ number_format($ingresosMesActual, 2) }}</h2>
                        <div class="mt-2 text-secondary" style="font-size:15px;">Total de ingresos en el periodo
                            seleccionado.
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3 mb-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted mb-2"><i class="mdi mdi-cash-minus text-danger me-1"></i> Egresos
                        </h6>
                        <h2 class="fw-bold text-danger">S/{{ number_format($egresosMesActual, 2) }}</h2>
                        <div class="mt-2 text-secondary" style="font-size:15px;">Total de egresos en el periodo
                            seleccionado.
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3 mb-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted mb-2"><i class="mdi mdi-package-variant text-info me-1"></i>
                            Productos
                            con Insumos</h6>
                        <h2 class="fw-bold text-info">{{ $productosConInsumos }}</h2>
                        <div class="mt-2 text-secondary" style="font-size:15px;">Cantidad de productos que tienen insumos
                            registrados.</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-3 mb-4">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted mb-2"><i
                                class="mdi mdi-calculator-variant text-warning me-1"></i>
                            Balance</h6>
                        <h2 class="fw-bold text-warning">S/{{ number_format($ingresosMesActual - $egresosMesActual, 2) }}
                        </h2>
                        <div class="mt-2 text-secondary" style="font-size:15px;">Ingresos menos egresos en el periodo
                            seleccionado.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <h5 class="card-header text-center">Distribución de Stock</h5>
                    <p class="text-center text-muted mb-0">Top 10 productos con más stock</p>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <div style="position: relative; height: 350px; width: 350px;">
                            <canvas id="pieStock"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <h5 class="card-header text-center">Ingresos vs Egresos por Tipo de Recibo</h5>
                    <div class="card-body">
                        <canvas id="barRecibo"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <!-- Espacio para futuros gráficos -->
            </div>
        </div>

        <div class="row">

            <div class="col-md-12 mb-4">
                <div class="card h-100">
                    <h5 class="card-header text-center">Insumos por Producto</h5>
                    <p class="text-center text-muted mb-0">Cantidad de insumos por producto</p>
                    <div class="card-body">
                        <canvas id="areaChart" style="height: 350px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 mb-4">
                <div class="card h-100">
                    <h5 class="card-header text-center">Ingresos Mensuales</h5>
                    <p class="text-center text-muted mb-0">Evolución de ingresos vs egresos por mes</p>
                    <div class="card-body">
                        <canvas id="lineChart" style="height: 400px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tablas de registros recientes -->
        <div class="row">
            <!-- Tabla de Últimos Ingresos -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Últimos Ingresos</h6>
                        <small class="text-muted">Últimas transacciones realizadas</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="font-size: 12px;">Tipo</th>
                                        <th style="font-size: 12px;">Descripción</th>
                                        <th style="font-size: 12px;">Monto</th>
                                        <th style="font-size: 12px;">Fecha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($ultimosIngresos as $ingreso)
                                        <tr>
                                            <td>
                                                <span class="badge bg-success" style="font-size: 10px;">
                                                    {{ $ingreso->expense_type }}
                                                </span>
                                            </td>
                                            <td style="font-size: 12px;">
                                                {{ Str::limit($ingreso->description, 25) }}
                                            </td>
                                            <td style="font-size: 12px;">
                                                <strong class="text-success">
                                                    S/ {{ number_format($ingreso->receipts->total ?? 0, 2) }}
                                                </strong>
                                            </td>
                                            <td style="font-size: 11px;" class="text-muted">
                                                {{ \Carbon\Carbon::parse($ingreso->date)->format('d/m/Y') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">
                                                No hay ingresos registrados
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de Últimos Egresos -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-danger">Últimos Egresos</h6>
                        <small class="text-muted">Últimas transacciones realizadas</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="font-size: 12px;">Tipo</th>
                                        <th style="font-size: 12px;">Descripción</th>
                                        <th style="font-size: 12px;">Monto</th>
                                        <th style="font-size: 12px;">Fecha</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($ultimosEgresos as $egreso)
                                        <tr>
                                            <td>
                                                <span class="badge bg-danger" style="font-size: 10px;">
                                                    {{ $egreso->expense_type }}
                                                </span>
                                            </td>
                                            <td style="font-size: 12px;">
                                                {{ Str::limit($egreso->description, 25) }}
                                            </td>
                                            <td style="font-size: 12px;">
                                                <strong class="text-danger">
                                                    S/ {{ number_format($egreso->receipts->total ?? 0, 2) }}
                                                </strong>
                                            </td>
                                            <td style="font-size: 11px;" class="text-muted">
                                                {{ \Carbon\Carbon::parse($egreso->date)->format('d/m/Y') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">
                                                No hay egresos registrados
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de Historial de Actividades -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-info">Actividad Reciente</h6>
                        <small class="text-muted">Últimas actividades del sistema</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="font-size: 12px;">Usuario</th>
                                        <th style="font-size: 12px;">Actividad</th>
                                        <th style="font-size: 12px;">Módulo</th>
                                        <th style="font-size: 12px;">Tiempo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($historialActividades as $actividad)
                                        <tr>
                                            <td style="font-size: 12px;">
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2"
                                                        style="width: 25px; height: 25px; font-size: 10px;">
                                                        {{ strtoupper(substr($actividad->user ?? 'U', 0, 1)) }}
                                                    </div>
                                                    {{ $actividad->user ?? 'Usuario' }}
                                                </div>
                                            </td>
                                            <td style="font-size: 11px;">
                                                {{ Str::limit($actividad->description, 20) }}
                                            </td>
                                            <td>
                                                <span class="badge bg-info" style="font-size: 9px;">
                                                    {{ $actividad->modulo }}
                                                </span>
                                            </td>
                                            <td style="font-size: 10px;" class="text-muted">
                                                {{ $actividad->created_at ? $actividad->created_at->diffForHumans() : 'N/A' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">
                                                No hay actividades registradas
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Tutorial Listar -->
        <div class="modal fade" id="modalTutorialListar" tabindex="-1" aria-labelledby="modalTutorialListarLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content" style="height: 100vh; z-index: 1050;">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTutorialListarLabel">Tutorial: Inicio</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body text-center">
                        <video id="videoListar" width="100%" height="100%" controls>
                            <source src="{{ asset('videos/inicio.mp4') }}" type="video/mp4">
                            Tu navegador no soporta el video.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap JS para tooltips -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- html2canvas para captura de pantalla -->
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Captura de pantalla solo de la clase .captura
            document.getElementById('btnCapturaPantalla').addEventListener('click', function() {
                var captura = document.querySelector('.captura');
                html2canvas(captura, {
                    scale: 2, // mejora la resolución
                    backgroundColor: '#f5f5f5', // gris claro de fondo
                    useCORS: true // permite cargar imágenes externas si las hay
                }).then(function(canvas) {
                    var link = document.createElement('a');
                    link.download = 'captura_dashboard.png';
                    link.href = canvas.toDataURL();
                    link.click();
                });
            });
            // Comentarios ahora se muestran siempre debajo del porcentaje, no popover
            // SweetAlert2 para filtro de fechas
            document.getElementById('btnFiltrarFechas').addEventListener('click', function(e) {
                var inicio = document.getElementById('fecha_inicio').value;
                var fin = document.getElementById('fecha_fin').value;
                if (!inicio || !fin) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Fechas requeridas',
                        text: 'Debes seleccionar ambas fechas para filtrar.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }
                if (inicio > fin) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Rango inválido',
                        text: 'La fecha de inicio no puede ser mayor que la de fin.',
                        confirmButtonText: 'OK'
                    });
                    return;
                }
                Swal.fire({
                    title: '¿Filtrar por fechas?',
                    text: `Desde ${inicio} hasta ${fin}`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, filtrar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('formFechas').submit();
                    }
                });
            });
            // Gráfico de Distribución de Stock - Pie Chart
            var ctxPie = document.getElementById('pieStock').getContext('2d');
            new Chart(ctxPie, {
                type: 'pie',
                data: {
                    labels: {!! json_encode($productLabels) !!},
                    datasets: [{
                        data: {!! json_encode($productStockData) !!},
                        backgroundColor: [
                            '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
                            '#FF9F40', '#FF6384', '#C9CBCF', '#4BC0C0', '#FF6384'
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        hoverBorderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 15,
                                font: {
                                    size: 10
                                },
                                generateLabels: function(chart) {
                                    const data = chart.data;
                                    if (data.labels.length && data.datasets.length) {
                                        return data.labels.map((label, i) => {
                                            const value = data.datasets[0].data[i];
                                            return {
                                                text: `${label}: ${value} unidades`,
                                                fillStyle: data.datasets[0].backgroundColor[i],
                                                strokeStyle: data.datasets[0].borderColor,
                                                lineWidth: data.datasets[0].borderWidth,
                                                pointStyle: 'circle',
                                                hidden: false,
                                                index: i
                                            };
                                        });
                                    }
                                    return [];
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                title: function(context) {
                                    return context[0].label;
                                },
                                label: function(context) {
                                    const value = context.parsed;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return `Stock: ${value} unidades (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });

            // Gráfico de Ingresos vs Egresos (mantener como está)
            var ctx = document.getElementById('barRecibo').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($tipos) !!},
                    datasets: [{
                            label: 'Ingresos',
                            data: {!! json_encode($ingresos) !!},
                            backgroundColor: '#28a745'
                        },
                        {
                            label: 'Egresos',
                            data: {!! json_encode($egresos) !!},
                            backgroundColor: '#dc3545'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Gráfico de Línea - Ingresos vs Egresos Mensuales
            var ctxLine = document.getElementById('lineChart').getContext('2d');
            new Chart(ctxLine, {
                type: 'line',
                data: {
                    labels: {!! json_encode($meses) !!},
                    datasets: [{
                        label: 'Ingresos',
                        data: {!! json_encode($ingresosData) !!},
                        borderColor: '#36A2EB',
                        backgroundColor: 'rgba(54, 162, 235, 0.1)',
                        borderWidth: 3,
                        fill: false,
                        tension: 0.3,
                        pointBackgroundColor: '#36A2EB',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }, {
                        label: 'Egresos',
                        data: {!! json_encode($egresosData) !!},
                        borderColor: '#4BC0C0',
                        backgroundColor: 'rgba(75, 192, 192, 0.1)',
                        borderWidth: 3,
                        fill: false,
                        tension: 0.3,
                        pointBackgroundColor: '#4BC0C0',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: {
                                    size: 14
                                }
                            }
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': S/ ' + context.parsed.y
                                        .toLocaleString('es-PE', {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        });
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            display: true,
                            title: {
                                display: true,
                                text: 'Mes',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            },
                            grid: {
                                display: true,
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        y: {
                            display: true,
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Monto (S/)',
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            },
                            ticks: {
                                callback: function(value) {
                                    return 'S/ ' + value.toLocaleString('es-PE');
                                }
                            },
                            grid: {
                                display: true,
                                color: 'rgba(0, 0, 0, 0.1)'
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

            // Gráfico de Área - Insumos por Producto
            var ctxArea = document.getElementById('areaChart').getContext('2d');
            new Chart(ctxArea, {
                type: 'line',
                data: {
                    labels: {!! json_encode($insumosLabels) !!},
                    datasets: [{
                        label: 'Cantidad de Insumos',
                        data: {!! json_encode($insumosData) !!},
                        borderColor: '#4BC0C0',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#4BC0C0',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8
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
                            mode: 'index',
                            intersect: false,
                            callbacks: {
                                title: function(context) {
                                    return context[0].label;
                                },
                                label: function(context) {
                                    return 'Insumos: ' + context.parsed.y + ' unidades';
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            display: true,
                            title: {
                                display: true,
                                text: 'Productos',
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                }
                            },
                            ticks: {
                                maxRotation: 45,
                                minRotation: 45,
                                font: {
                                    size: 10
                                }
                            },
                            grid: {
                                display: true,
                                color: 'rgba(0, 0, 0, 0.1)'
                            }
                        },
                        y: {
                            display: true,
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Cantidad de Insumos',
                                font: {
                                    size: 12,
                                    weight: 'bold'
                                }
                            },
                            ticks: {
                                stepSize: 1,
                                callback: function(value) {
                                    return value + ' unidades';
                                }
                            },
                            grid: {
                                display: true,
                                color: 'rgba(0, 0, 0, 0.1)'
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
        });
    </script>
@endsection
