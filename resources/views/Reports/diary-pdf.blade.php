<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte Diario - {{ $today }}</title>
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
        
        /* Sección de gráficos/estadísticas */
        .charts-section {
            margin-bottom: 20px;
        }
        .chart-container {
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .chart-title {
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte Diario de Ingresos y Egresos</h1>
        <p>Fecha: {{ \Carbon\Carbon::parse($today)->format('d/m/Y') }}</p>
        <p>Generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>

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
                    <h4>Saldo del Día</h4>
                    <div class="amount saldo">S/ {{ number_format($totalIngreso - $totalEgreso, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos y Estadísticas -->
    <div class="charts-section">
        <div class="chart-container">
            <div class="chart-title">Distribución por Métodos de Pago</div>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th style="color: black;">Método de Pago</th>
                        <th style="color: black;">Ingresos</th>
                        <th style="color: black;">Egresos</th>
                        <th style="color: black;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paymentMethods as $method => $amounts)
                    <tr>
                        <td style="text-align: left;">{{ $method }}</td>
                        <td class="ingreso">S/ {{ number_format($amounts['ingresos'], 2) }}</td>
                        <td class="egreso">S/ {{ number_format($amounts['egresos'], 2) }}</td>
                        <td><strong>S/ {{ number_format($amounts['ingresos'] + $amounts['egresos'], 2) }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="chart-container">
            <div class="chart-title">Distribución por Tipos de Recibo</div>
            <table class="stats-table">
                <thead>
                    <tr>
                        <th style="color: black;">Tipo de Recibo</th>
                        <th style="color: black;">Ingresos</th>
                        <th style="color: black;">Egresos</th>
                        <th style="color: black;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($receiptTypes as $type => $amounts)
                    <tr>
                        <td style="text-align: left;">{{ $type }}</td>
                        <td class="ingreso">S/ {{ number_format($amounts['ingresos'], 2) }}</td>
                        <td class="egreso">S/ {{ number_format($amounts['egresos'], 2) }}</td>
                        <td><strong>S/ {{ number_format($amounts['ingresos'] + $amounts['egresos'], 2) }}</strong></td>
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
                    <th style="width: 8%;">#</th>
                    <th style="width: 15%;">Recibo</th>
                    <th style="width: 20%;">Cliente/Proveedor</th>
                    <th style="width: 25%;">Concepto</th>
                    <th style="width: 10%;">Egreso</th>
                    <th style="width: 10%;">Ingreso</th>
                    <th style="width: 12%;">Pago</th>
                </tr>
            </thead>
            <tbody>
                @foreach($expenses as $index => $expense)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        {{ $expense->receipts->receipt_type ?? '-' }}
                        @if($expense->receipts->number)
                            <br><small>#{{ $expense->receipts->number }}</small>
                        @endif
                    </td>
                    <td>
                        @if($expense->receipts->customers)
                            <strong>Cliente:</strong><br>{{ substr($expense->receipts->customers->name, 0, 30) }}
                        @elseif($expense->receipts->suppliers)
                            <strong>Proveedor:</strong><br>{{ substr($expense->receipts->suppliers->razon_social, 0, 30) }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $expense->description ?? '-' }}</td>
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

    <div class="footer">
        <p>Reporte generado automáticamente por el Sistema de Control Diario</p>
        <p>Total de registros: {{ count($expenses) }} | Página generada el {{ date('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
