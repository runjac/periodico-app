<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte General de Ingresos y Egresos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 15px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 22px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
            font-size: 11px;
        }
        
        /* Sección de resumen */
        .summary-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
        }
        .summary-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }
        .summary-row {
            display: table-row;
        }
        .summary-cell {
            display: table-cell;
            width: 33.33%;
            padding: 8px;
            text-align: center;
            border: 1px solid #ddd;
            vertical-align: middle;
        }
        .summary-cell h4 {
            margin: 0 0 5px 0;
            font-size: 12px;
            color: #495057;
        }
        .summary-cell .amount {
            font-size: 14px;
            font-weight: bold;
        }
        .ingreso { color: #28a745; }
        .egreso { color: #dc3545; }
        .saldo { color: #17a2b8; }
        
        /* Sección de estadísticas */
        .stats-section {
            margin-bottom: 20px;
        }
        .stats-container {
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .stats-title {
            font-size: 12px;
            font-weight: bold;
            color: #495057;
            margin-bottom: 10px;
            text-align: center;
            border-bottom: 1px solid #eee;
            padding-bottom: 5px;
        }
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        .stats-table th,
        .stats-table td {
            border: 1px solid #ddd;
            padding: 5px;
            text-align: center;
        }
        .stats-table th {
            background-color: #f1f3f4;
            font-weight: bold;
        }
        
        /* Tabla principal */
        .data-section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #495057;
            margin-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
            font-size: 8px;
        }
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        /* Badges para tipos de pago */
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            color: white;
        }
        .badge-danger { background-color: #dc3545; }
        .badge-primary { background-color: #007bff; }
        .badge-success { background-color: #28a745; }
        .badge-warning { background-color: #ffc107; color: #212529; }
        .badge-secondary { background-color: #6c757d; }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        /* Filtros aplicados */
        .filters-section {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 9px;
        }
        .filters-title {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .page-break {
            page-break-before: always;
        }
        
        /* Período de fechas */
        .period-info {
            background-color: #e3f2fd;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 10px;
            border-left: 4px solid #2196f3;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte General de Ingresos y Egresos</h1>
        <p>Generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>

    @if($filters['fecha_inicio'] || $filters['fecha_fin'])
    <div class="period-info">
        <strong>Período del Reporte:</strong>
        @if($filters['fecha_inicio'] && $filters['fecha_fin'])
            Desde {{ \Carbon\Carbon::parse($filters['fecha_inicio'])->format('d/m/Y') }} 
            hasta {{ \Carbon\Carbon::parse($filters['fecha_fin'])->format('d/m/Y') }}
        @elseif($filters['fecha_inicio'])
            Desde {{ \Carbon\Carbon::parse($filters['fecha_inicio'])->format('d/m/Y') }} en adelante
        @elseif($filters['fecha_fin'])
            Hasta {{ \Carbon\Carbon::parse($filters['fecha_fin'])->format('d/m/Y') }}
        @endif
    </div>
    @endif

    @if($filters['motion'] || $filters['receipt_type'] || $filters['payment_type'] || $filters['search'])
    <div class="filters-section">
        <div class="filters-title">Filtros Aplicados:</div>
        @if($filters['motion'])
            <div><strong>Tipo:</strong> {{ $filters['motion'] }}</div>
        @endif
        @if($filters['receipt_type'])
            <div><strong>Tipo de Recibo:</strong> {{ $filters['receipt_type'] }}</div>
        @endif
        @if($filters['payment_type'])
            <div><strong>Método de Pago:</strong> {{ $filters['payment_type'] }}</div>
        @endif
        @if($filters['search'])
            <div><strong>Búsqueda:</strong> {{ $filters['search'] }}</div>
        @endif
    </div>
    @endif

    <!-- Resumen General -->
    <div class="summary-section">
        <div class="summary-grid">
            <div class="summary-row">
                <div class="summary-cell">
                    <h4>Total Ingresos</h4>
                    <div class="amount ingreso">S/ {{ number_format($totalIngreso, 2) }}</div>
                </div>
                <div class="summary-cell">
                    <h4>Total Egresos</h4>
                    <div class="amount egreso">S/ {{ number_format($totalEgreso, 2) }}</div>
                </div>
                <div class="summary-cell">
                    <h4>Saldo Neto</h4>
                    <div class="amount saldo">S/ {{ number_format($totalIngreso - $totalEgreso, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="stats-section">
        <div class="stats-container">
            <div class="stats-title">Distribución por Métodos de Pago</div>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th style="color: black;">Método de Pago</th>
                        <th style="color: black;">Ingresos</th>
                        <th style="color: black;">Egresos</th>
                        <th style="color: black;">Total</th>
                        <th style="color: black;">% del Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $grandTotal = $totalIngreso + $totalEgreso;
                    @endphp
                    @foreach($paymentMethods as $method => $amounts)
                        @php
                            $methodTotal = $amounts['ingresos'] + $amounts['egresos'];
                            $percentage = $grandTotal > 0 ? ($methodTotal / $grandTotal) * 100 : 0;
                        @endphp
                        <tr>
                            <td style="text-align: left;">{{ $method }}</td>
                            <td class="ingreso">S/ {{ number_format($amounts['ingresos'], 2) }}</td>
                            <td class="egreso">S/ {{ number_format($amounts['egresos'], 2) }}</td>
                            <td><strong>S/ {{ number_format($methodTotal, 2) }}</strong></td>
                            <td>{{ number_format($percentage, 1) }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="stats-container">
            <div class="stats-title">Distribución por Tipos de Recibo</div>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th style="color: black;">Tipo de Recibo</th>
                        <th style="color: black;">Ingresos</th>
                        <th style="color: black;">Egresos</th>
                        <th style="color: black;">Total</th>
                        <th style="color: black;">% del Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($receiptTypes as $type => $amounts)
                        @php
                            $typeTotal = $amounts['ingresos'] + $amounts['egresos'];
                            $percentage = $grandTotal > 0 ? ($typeTotal / $grandTotal) * 100 : 0;
                        @endphp
                        <tr>
                            <td style="text-align: left;">{{ $type }}</td>
                            <td class="ingreso">S/ {{ number_format($amounts['ingresos'], 2) }}</td>
                            <td class="egreso">S/ {{ number_format($amounts['egresos'], 2) }}</td>
                            <td><strong>S/ {{ number_format($typeTotal, 2) }}</strong></td>
                            <td>{{ number_format($percentage, 1) }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Datos Detallados -->
    <div class="data-section">
        <div class="section-title">Detalle de Transacciones ({{ count($expenses) }} registros)</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 6%;">#</th>
                    <th style="width: 8%;">Fecha</th>
                    <th style="width: 12%;">Recibo</th>
                    <th style="width: 20%;">Cliente/Proveedor</th>
                    <th style="width: 22%;">Concepto</th>
                    <th style="width: 10%;">Egreso</th>
                    <th style="width: 10%;">Ingreso</th>
                    <th style="width: 12%;">Pago</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expenses as $index => $expense)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($expense->date)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        {{ $expense->receipts->receipt_type ?? '-' }}
                        @if($expense->receipts->number)
                            <br><small>#{{ $expense->receipts->number }}</small>
                        @endif
                    </td>
                    <td>
                        @if($expense->receipts->customers)
                            <strong>Cliente:</strong><br>{{ substr($expense->receipts->customers->name, 0, 25) }}
                        @elseif($expense->receipts->suppliers)
                            <strong>Proveedor:</strong><br>{{ substr($expense->receipts->suppliers->razon_social, 0, 25) }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ substr($expense->description ?? '-', 0, 30) }}</td>
                    <td class="text-right">
                        @if($expense->motion === 'Egreso')
                            <span class="egreso">S/ {{ number_format($expense->receipts->total ?? 0, 2) }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">
                        @if($expense->motion === 'Ingreso')
                            <span class="ingreso">S/ {{ number_format($expense->receipts->total ?? 0, 2) }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-center">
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
                        <span class="badge {{ $badgeClass }}">{{ $pago ?: '-' }}</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Resumen por tipo de movimiento -->
    <div class="stats-section">
        @php
            $ingresos = $expenses->where('motion', 'Ingreso');
            $egresos = $expenses->where('motion', 'Egreso');
        @endphp
        
        <div class="stats-container">
            <div class="stats-title">Resumen por Tipo de Movimiento</div>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th style="color: black;">Tipo</th>
                        <th style="color: black;">Cantidad</th>
                        <th style="color: black;">Monto Total</th>
                        <th style="color: black;">Promedio</th>
                        <th style="color: black;">% Participación</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-align: left; color: #28a745;"><strong>Ingresos</strong></td>
                        <td>{{ count($ingresos) }}</td>
                        <td class="ingreso">S/ {{ number_format($totalIngreso, 2) }}</td>
                        <td>S/ {{ count($ingresos) > 0 ? number_format($totalIngreso / count($ingresos), 2) : '0.00' }}</td>
                        <td>{{ $grandTotal > 0 ? number_format(($totalIngreso / $grandTotal) * 100, 1) : '0.0' }}%</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; color: #dc3545;"><strong>Egresos</strong></td>
                        <td>{{ count($egresos) }}</td>
                        <td class="egreso">S/ {{ number_format($totalEgreso, 2) }}</td>
                        <td>S/ {{ count($egresos) > 0 ? number_format($totalEgreso / count($egresos), 2) : '0.00' }}</td>
                        <td>{{ $grandTotal > 0 ? number_format(($totalEgreso / $grandTotal) * 100, 1) : '0.0' }}%</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="footer">
        <p>Reporte generado automáticamente por el Sistema de Control General</p>
        <p>Total de registros: {{ count($expenses) }} | Página generada el {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
