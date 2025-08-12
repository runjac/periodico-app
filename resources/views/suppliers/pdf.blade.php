<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Proveedores</title>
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
            padding: 6px;
            text-align: left;
            font-size: 9px;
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
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .stats {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }
        .ruc-code {
            font-family: 'Courier New', monospace;
            background-color: #e9ecef;
            padding: 2px 4px;
            border-radius: 3px;
            font-weight: bold;
        }
        .status-badge {
            padding: 2px 6px;
            border-radius: 3px;
            color: white;
            font-weight: bold;
        }
        .status-activo {
            background-color: #28a745;
        }
        .status-inactivo {
            background-color: #dc3545;
        }
        .status-other {
            background-color: #6c757d;
        }
        .location-cell {
            font-size: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Lista de Proveedores</h1>
        <p>Reporte generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <div class="stats">
        <strong>Total de proveedores: {{ count($suppliers) }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 12%;">RUC/DNI</th>
                <th style="width: 25%;">Razón Social</th>
                <th style="width: 20%;">Dirección</th>
                <th style="width: 10%;">Estado</th>
                <th style="width: 10%;">Condición</th>
                <th style="width: 18%;">Ubicación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suppliers as $index => $supplier)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    <span class="ruc-code">{{ $supplier->ruc ?? '-' }}</span>
                </td>
                <td>{{ $supplier->razon_social ?? '-' }}</td>
                <td>{{ $supplier->direccion ?? '-' }}</td>
                <td>
                    @php
                        $statusClass = 'status-other';
                        if (strtolower($supplier->estado) === 'activo') $statusClass = 'status-activo';
                        elseif (strtolower($supplier->estado) === 'inactivo') $statusClass = 'status-inactivo';
                    @endphp
                    <span class="status-badge {{ $statusClass }}">{{ $supplier->estado ?? '-' }}</span>
                </td>
                <td>{{ $supplier->condicion ?? '-' }}</td>
                <td class="location-cell">
                    {{ $supplier->distrito ?? '' }}@if($supplier->distrito && ($supplier->provincia || $supplier->departamento)),@endif
                    {{ $supplier->provincia ?? '' }}@if($supplier->provincia && $supplier->departamento),@endif
                    {{ $supplier->departamento ?? '' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Sistema de Gestión - {{ config('app.name') }} | Generado automáticamente</p>
    </div>
</body>
</html>
