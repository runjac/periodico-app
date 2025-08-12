<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Procesos</title>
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
        .total-records {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
            color: #007bff;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Historial de Procesos</h1>
        <p>Reporte generado el {{ date('d/m/Y H:i:s') }}</p>
        <p>Lista completa de procesos registrados en el sistema</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 8%;">#</th>
                <th style="width: 35%;">Descripción</th>
                <th style="width: 15%;">Módulo</th>
                <th style="width: 12%;">Código Módulo</th>
                <th style="width: 15%;">Usuario</th>
                <th style="width: 15%;">Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach($processes as $process)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $process->description }}</td>
                <td>{{ $process->modulo }}</td>
                <td class="text-center">{{ $process->codigo_modulo }}</td>
                <td>{{ $process->user }}</td>
                <td class="text-center">{{ $process->created_at ? $process->created_at->format('d/m/Y H:i') : '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-records">
        Total de registros: {{ count($processes) }}
    </div>

    <div class="footer">
        <p>Este documento fue generado automáticamente por el sistema</p>
        <p>{{ config('app.name', 'Sistema de Gestión') }} - {{ date('Y') }}</p>
    </div>
</body>
</html>
