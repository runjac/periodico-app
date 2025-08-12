<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Consumo de Productos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #007bff;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .filter-info {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        .filter-info h3 {
            margin: 0 0 10px 0;
            color: #007bff;
            font-size: 16px;
        }
        .filter-item {
            display: inline-block;
            width: 48%;
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .control-header {
            background-color: #e3f2fd !important;
            font-weight: bold;
            color: #1565c0;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .summary {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        .summary h3 {
            margin: 0 0 10px 0;
            color: #007bff;
            font-size: 16px;
        }
        .summary-item {
            display: inline-block;
            width: 48%;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Control de Consumo de Productos</h1>
        <p>Fecha de generación: {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Total de controles: {{ count($controls) }}</p>
    </div>

    @if($fechaInicio || $fechaFin)
        <div class="filter-info">
            <h3>Filtros Aplicados</h3>
            @if($fechaInicio)
                <div class="filter-item">
                    <strong>Fecha desde:</strong> {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }}
                </div>
            @endif
            @if($fechaFin)
                <div class="filter-item">
                    <strong>Fecha hasta:</strong> {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
                </div>
            @endif
        </div>
    @endif

    @if(count($controls) > 0)
        <div class="summary">
            <h3>Resumen de Consumos</h3>
            @php
                $totalControles = count($controls);
                $totalProductosConsumidos = 0;
                $totalCantidadConsumida = 0;
                $fechaInicio = null;
                $fechaFin = null;
                
                foreach($controls as $control) {
                    $totalProductosConsumidos += $control->inputs->count();
                    $totalCantidadConsumida += $control->inputs->sum('amount');
                    
                    if (!$fechaInicio || $control->date < $fechaInicio) {
                        $fechaInicio = $control->date;
                    }
                    if (!$fechaFin || $control->date > $fechaFin) {
                        $fechaFin = $control->date;
                    }
                }
                
                $promedioPorControl = $totalControles > 0 ? round($totalCantidadConsumida / $totalControles, 2) : 0;
            @endphp
            
            <div class="summary-item">
                <strong>Total de controles:</strong> {{ $totalControles }}
            </div>
            <div class="summary-item">
                <strong>Productos consumidos:</strong> {{ $totalProductosConsumidos }}
            </div>
            <div class="summary-item">
                <strong>Cantidad total consumida:</strong> {{ $totalCantidadConsumida }} unidades
            </div>
            <div class="summary-item">
                <strong>Promedio por control:</strong> {{ $promedioPorControl }} unidades
            </div>
            @if($fechaInicio && $fechaFin)
                <div class="summary-item">
                    <strong>Período:</strong> {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
                </div>
                <div class="summary-item">
                    <strong>Días de actividad:</strong> {{ \Carbon\Carbon::parse($fechaInicio)->diffInDays(\Carbon\Carbon::parse($fechaFin)) + 1 }} días
                </div>
            @endif
        </div>

        <table>
            <thead>
                <tr>
                    <th width="15%">Fecha</th>
                    <th width="15%">Código</th>
                    <th width="40%">Producto</th>
                    <th width="15%">Cantidad</th>
                    <th width="15%">Stock Después</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($controls as $control)
                    @if($control->inputs->count() > 0)
                        @foreach($control->inputs as $index => $input)
                            @if($input->product)
                                <tr @if($index === 0) class="control-header" @endif>
                                    <td>
                                        @if($index === 0)
                                            {{ \Carbon\Carbon::parse($control->date)->format('d/m/Y') }}
                                        @endif
                                    </td>
                                    <td>{{ $input->product->code }}</td>
                                    <td>{{ $input->product->name }}</td>
                                    <td>{{ $input->amount }}</td>
                                    <td>{{ $input->stock }}</td>
                                </tr>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </tbody>
        </table>
    @else
        <div class="summary">
            <h3>Sin Registros</h3>
            <p>No se encontraron controles de consumo para los criterios especificados.</p>
        </div>
    @endif

    <div class="footer">
        <p>
            Este reporte fue generado automáticamente el {{ now()->format('d/m/Y') }} a las {{ now()->format('H:i:s') }}.<br>
            Sistema de Gestión de Inventario - Control de Consumo de Productos - Todos los derechos reservados.
        </p>
    </div>
</body>
</html>
