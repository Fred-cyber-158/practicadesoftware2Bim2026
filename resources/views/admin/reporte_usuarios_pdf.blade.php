<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Personal - Sistema de Deshidratación Solar</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; }
        h1 { text-align: center; color: #e65100; }
        .sub { text-align: center; font-size: 12px; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #f57c00; color: white; padding: 10px; font-size: 13px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #ddd; font-size: 12px; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <h1>Sistema de Deshidratación Solar</h1>
    <div class="sub">Reporte de Usuarios y Privilegios del Sistema de Deshidratación Solar</div>
    <table>
        <thead>
            <tr>
                <th>Nro</th>
                <th>Nombre del Operador</th>
                <th>Correo Electrónico</th>
                <th>Rol de Acceso</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usuarios as $u)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->rol }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>