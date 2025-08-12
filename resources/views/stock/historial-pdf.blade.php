<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Stock - {{ $product->name }}</title>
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
        .product-info {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        .product-info h3 {
            margin: 0 0 10px 0;
            color: #007bff;
            font-size: 16px;
        }
        .product-info-item {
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
        .entrada {
            background-color: #e3f2fd !important;
            color: #1565c0;
        }
        .salida {
            background-color: #fce4ec !important;
            color: #c2185b;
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
        <h1>Historial de Stock</h1>
        <p>Fecha de generación: {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Total de movimientos: {{ count($historial) }}</p>
    </div>

    <div class="product-info">
        <h3>Información del Producto</h3>
        <div class="product-info-item">
            <strong>Código:</strong> {{ $product->code }}
        </div>
        <div class="product-info-item">
            <strong>Nombre:</strong> {{ $product->name }}
        </div>
        @php
            $stock = App\Models\Stock::where('id_product', $product->id)->first();
        @endphp
        <div class="product-info-item">
            <strong>Stock actual:</strong> {{ $stock ? $stock->stock : 0 }} unidades
        </div>
        {{-- <div class="product-info-item">
            <strong>Precio:</strong> S/ {{ number_format($product->price, 2) }}
        </div> --}}
    </div>

    @if(count($historial) > 0)
        <div class="summary">
            <h3>Resumen de Movimientos</h3>
            @php
                $totalMovimientos = count($historial);
                $entradas = $historial->where('movimiento', 'Entrada')->count();
                $salidas = $historial->where('movimiento', 'Salida')->count();
                $totalEntradas = $historial->where('movimiento', 'Entrada')->sum('cantidad');
                $totalSalidas = $historial->where('movimiento', 'Salida')->sum('cantidad');
            @endphp
            
            <div class="summary-item">
                <strong>Total movimientos:</strong> {{ $totalMovimientos }}
            </div>
            <div class="summary-item">
                <strong>Entradas:</strong> {{ $entradas }} ({{ $totalEntradas }} unidades)
            </div>
            <div class="summary-item">
                <strong>Salidas:</strong> {{ $salidas }} ({{ $totalSalidas }} unidades)
            </div>
            <div class="summary-item">
                <strong>Diferencia neta:</strong> {{ $totalEntradas - $totalSalidas }} unidades
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="15%">#</th>
                    <th width="30%">Fecha</th>
                    <th width="20%">Cantidad</th>
                    <th width="15%">Stock</th>
                    <th width="20%">Movimiento</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($historial as $index => $item)
                    <tr class="{{ $item->movimiento == 'Entrada' ? 'entrada' : 'salida' }}">
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->fecha }}</td>
                        <td>{{ $item->cantidad }}</td>
                        <td>{{ $item->stock }}</td>
                        <td>{{ $item->movimiento }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="summary">
            <h3>Sin Movimientos</h3>
            <p>No se encontraron movimientos de stock para este producto.</p>
        </div>
    @endif

    <div class="footer">
        <p>
            Este reporte fue generado automáticamente el {{ now()->format('d/m/Y') }} a las {{ now()->format('H:i:s') }}.<br>
            Sistema de Gestión de Inventario - Todos los derechos reservados.<br>
            Historial de: {{ $product->name }} ({{ $product->code }})
        </p>
    </div>
</body>
</html>
