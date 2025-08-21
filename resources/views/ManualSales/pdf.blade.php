{{-- filepath: resources/views/ManualSales/pdf.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Ventas Electrónicas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 15px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 15px;
        }
        .company-name {
            font-size: 20px;
            font-weight: bold;
            color: #0d6efd;
            margin-bottom: 5px;
        }
        .report-title {
            font-size: 16px;
            color: #666;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 12px;
            color: #888;
        }
        .filters {
            margin-bottom: 20px;
            padding: 12px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #0d6efd;
        }
        .filters h4 {
            margin: 0 0 8px 0;
            color: #0d6efd;
            font-size: 12px;
        }
        .filter-item {
            margin-bottom: 3px;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 9px;
        }
        th, td {
            border: 1px solid #dee2e6;
            padding: 6px 4px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #0d6efd;
            color: white;
            font-weight: bold;
            text-align: center;
            font-size: 8px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .status-active { 
            color: #198754; 
            font-weight: bold;
            background-color: #d1e7dd;
            padding: 2px 4px;
            border-radius: 3px;
        }
        .status-cancelled { 
            color: #dc3545; 
            font-weight: bold;
            background-color: #f8d7da;
            padding: 2px 4px;
            border-radius: 3px;
        }
        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        .summary h4 {
            margin: 0 0 10px 0;
            color: #0d6efd;
            font-size: 14px;
        }
        .summary-grid {
            display: table;
            width: 100%;
        }
        .summary-row {
            display: table-row;
        }
        .summary-cell {
            display: table-cell;
            padding: 5px 10px;
            border-bottom: 1px solid #dee2e6;
        }
        .summary-label {
            font-weight: bold;
            width: 40%;
        }
        .summary-value {
            text-align: right;
            font-weight: bold;
            color: #0d6efd;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
        }
        .products-cell {
            max-width: 150px;
            word-wrap: break-word;
            font-size: 8px;
        }
        .amount-cell {
            font-weight: bold;
            color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">Sistema de Ventas Electrónicas</div>
        <div class="report-title">Reporte de Ventas Electrónicas</div>
        <div class="subtitle">Generado el {{ date('d/m/Y') }} a las {{ date('H:i:s') }}</div>
    </div>

    <div class="filters">
        <h4>Filtros Aplicados:</h4>
        @if($search)
            <div class="filter-item"><strong>Búsqueda:</strong> {{ $search }}</div>
        @endif
        @if($fechaInicio)
            <div class="filter-item"><strong>Fecha desde:</strong> {{ date('d/m/Y', strtotime($fechaInicio)) }}</div>
        @endif
        @if($fechaFin)
            <div class="filter-item"><strong>Fecha hasta:</strong> {{ date('d/m/Y', strtotime($fechaFin)) }}</div>
        @endif
        <div class="filter-item"><strong>Total de registros:</strong> {{ count($manualSales) }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 8%;">Fecha</th>
                <th style="width: 8%;">Tipo</th>
                <th style="width: 10%;">Serie-Número</th>
                <th style="width: 15%;">Cliente</th>
                <th style="width: 10%;">DNI/RUC</th>
                <th style="width: 12%;">Descripción</th>
                <th style="width: 8%;">Pago</th>
                <th style="width: 8%;">Total</th>
                <th style="width: 6%;">Estado</th>
                <th style="width: 15%;">Productos</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalGeneral = 0;
                $totalActivos = 0;
                $totalAnulados = 0;
                $contadorActivos = 0;
                $contadorAnulados = 0;
            @endphp
            @foreach($manualSales as $sale)
                @php
                    $isAnulado = $sale->receipts->creditNote ? true : false;
                    $isAnuladoCampo = isset($sale->receipts->anulado) && strtolower($sale->receipts->anulado) === 'anulado';
                    $total = $sale->receipts->total ?? 0;
                    $totalGeneral += $total;
                    
                    if( $isAnuladoCampo) {
                        $totalAnulados += $total;
                        $contadorAnulados++;
                    } else {
                        $totalActivos += $total;
                        $contadorActivos++;
                    }
                    
                    $productos = $sale->receipts->manualSales->map(function($item) {
                        return $item->detail . ' (x' . $item->amount . ')';
                    })->implode(', ');
                @endphp
                <tr>
                    <td>{{ date('d/m/Y', strtotime($sale->date)) }}</td>
                    <td>{{ $sale->receipts->receipt_type ?? 'N/A' }}</td>
                    <td>{{ ($sale->receipts->serie ?? '') . '-' . ($sale->receipts->number ?? '') }}</td>
                    <td>{{ $sale->receipts->customers->name ?? 'Sin cliente' }}</td>
                    <td>{{ $sale->receipts->customers->dni ?? 'N/A' }}</td>
                    <td>{{ $sale->description ?? '-' }}</td>
                    <td>{{ $sale->receipts->payment_type ?? 'N/A' }}</td>
                    <td class="text-right amount-cell">S/ {{ number_format($total, 2) }}</td>
                    <td class="text-center">
                        <span class="{{ ($isAnulado || $isAnuladoCampo) ? 'status-cancelled' : 'status-active' }}">
                            {{ ($isAnulado || $isAnuladoCampo) ? 'Anulado' : 'Activo' }}
                        </span>
                    </td>
                    <td class="products-cell">{{ $productos }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h4>Resumen del Reporte</h4>
        <div class="summary-grid">
            <div class="summary-row">
                <div class="summary-cell summary-label">Total General:</div>
                <div class="summary-cell summary-value">S/ {{ number_format($totalGeneral, 2) }}</div>
            </div>
            <div class="summary-row">
                <div class="summary-cell summary-label">Ventas Activas:</div>
                <div class="summary-cell summary-value">{{ $contadorActivos }} registros - S/ {{ number_format($totalActivos, 2) }}</div>
            </div>
            <div class="summary-row">
                <div class="summary-cell summary-label">Ventas Anuladas:</div>
                <div class="summary-cell summary-value">{{ $contadorAnulados }} registros - S/ {{ number_format($totalAnulados, 2) }}</div>
            </div>
            <div class="summary-row">
                <div class="summary-cell summary-label">Total de Registros:</div>
                <div class="summary-cell summary-value">{{ count($manualSales) }} ventas</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Este reporte fue generado automáticamente por el Sistema de Ventas Electrónicas</p>
        <p>Fecha y hora de generación: {{ date('d/m/Y H:i:s') }} | Usuario: {{ auth()->user()->name ?? 'Sistema' }}</p>
    </div>
</body>
</html>