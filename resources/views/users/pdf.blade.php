<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios</title>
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
        .stats {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }
        .rol-badge {
            padding: 4px 8px;
            border-radius: 4px;
            color: white;
            font-weight: bold;
        }
        .rol-admin {
            background-color: #dc3545;
        }
        .rol-editor {
            background-color: #28a745;
        }
        .rol-viewer {
            background-color: #17a2b8;
        }
        .rol-other {
            background-color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Lista de Usuarios</h1>
        <p>Reporte generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <div class="stats">
        <strong>Total de usuarios: {{ count($users) }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->name ?? '-' }}</td>
                <td>{{ $user->email ?? '-' }}</td>
                <td>
                    @php
                        $rolClass = 'rol-other';
                        if (strtolower($user->rol) === 'admin') $rolClass = 'rol-admin';
                        elseif (strtolower($user->rol) === 'editor') $rolClass = 'rol-editor';
                        elseif (strtolower($user->rol) === 'viewer') $rolClass = 'rol-viewer';
                    @endphp
                    <span class="rol-badge {{ $rolClass }}">{{ $user->rol ?? '-' }}</span>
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
