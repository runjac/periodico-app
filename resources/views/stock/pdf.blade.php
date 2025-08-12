<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Stock</title>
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
        tbody tr:hover {
            background-color: #f1f1f1;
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
        .low-stock {
            color: #dc3545;
            font-weight: bold;
        }
        .normal-stock {
            color: #28a745;
        }
        .medium-stock {
            color: #ffc107;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Lista de Stock de Productos</h1>
        <p>Fecha de generación: {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Total de productos con stock: {{ count($stocks) }}</p>
    </div>

    <div class="summary">
        <h3>Resumen de Stock</h3>
        @php
            $totalProductos = count($stocks);
            $stockBajo = $stocks->filter(function($stock) { return $stock->stock <= 5; })->count();
            $stockMedio = $stocks->filter(function($stock) { return $stock->stock > 5 && $stock->stock <= 20; })->count();
            $stockAlto = $stocks->filter(function($stock) { return $stock->stock > 20; })->count();
            $stockTotal = $stocks->sum('stock');
        @endphp
        
        <div class="summary-item">
            <strong>Total de productos:</strong> {{ $totalProductos }}
        </div>
        <div class="summary-item">
            <strong>Stock total:</strong> {{ $stockTotal }} unidades
        </div>
        <div class="summary-item">
            <strong class="low-stock">Stock bajo (≤5):</strong> {{ $stockBajo }} productos
        </div>
        <div class="summary-item">
            <strong class="medium-stock">Stock medio (6-20):</strong> {{ $stockMedio }} productos
        </div>
        <div class="summary-item">
            <strong class="normal-stock">Stock alto (>20):</strong> {{ $stockAlto }} productos
        </div>
        <div class="summary-item">
            <strong>Promedio de stock:</strong> {{ $totalProductos > 0 ? round($stockTotal / $totalProductos, 2) : 0 }} unidades/producto
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">#</th>
                <th width="20%">Código</th>
                <th width="50%">Producto</th>
                <th width="20%">Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stocks as $index => $stock)
                @if ($stock->product)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $stock->product->code }}</td>
                        <td>{{ $stock->product->name }}</td>
                        <td class="
                            @if($stock->stock <= 5) low-stock
                            @elseif($stock->stock <= 20) medium-stock
                            @else normal-stock
                            @endif
                        ">
                            {{ $stock->stock }}
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>
            Este reporte fue generado automáticamente el {{ now()->format('d/m/Y') }} a las {{ now()->format('H:i:s') }}.<br>
            Sistema de Gestión de Inventario - Todos los derechos reservados.
        </p>
    </div>
</body>
</html>
