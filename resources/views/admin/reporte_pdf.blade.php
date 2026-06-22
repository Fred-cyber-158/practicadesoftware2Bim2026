<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Monitoreo con Imágenes - Sistema de Deshidratación Solar</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; margin: 10px; }
        h1 { text-align: center; color: #e65100; margin-bottom: 5px; font-size: 26px; }
        .sub { text-align: center; font-size: 12px; color: #666; margin-bottom: 25px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #f57c00; color: white; padding: 12px 10px; font-size: 13px; text-align: left; text-transform: uppercase; }
        td { padding: 10px; border-bottom: 1px solid #eee; font-size: 12px; vertical-align: middle; }
        tr:nth-child(even) { background-color: #f1f1f1; }
        
        /* Ajustes para la miniatura de la fruta */
        .img-container { width: 60px; height: 60px; overflow: hidden; border: 1px solid #ccc; background-color: #fff; }
        .fruta-img { width: 100%; height: 100%; object-fit: cover; }
        .no-img { font-size: 10px; color: #999; font-style: italic; }

        .status { font-weight: bold; color: #2e7d32; }
        .status-trash { font-weight: bold; color: #c62828; }
    </style>
</head>
<body>

    <h1>Sistema de Deshidratación Solar</h1>
    <div class="sub">Reporte de Sistema de Deshidratación Solar</div>

    <table>
        <thead>
            <tr>
                <th style="width: 10%;">Nro</th>
                <th style="width: 15%;">Muestra</th>
                <th style="width: 35%;">Nombre de la Fruta</th>
                <th style="width: 13%;">Temp. (°C)</th>
                <th style="width: 13%;">Tiempo (Hrs)</th>
                <th style="width: 14%;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($frutas as $f)
                <tr>
                    <td style="font-weight: bold;">{{ $loop->iteration }}</td>
                    
                    <td>
                        @if($f->imagen && file_exists(public_path('storage/' . $f->imagen)))
                            <div class="img-container">
                                <img src="{{ public_path('storage/' . $f->imagen) }}" class="fruta-img">
                            </div>
                        @else
                            <span class="no-img">Sin foto</span>
                        @endif
                    </td>
                    
                    <td>
                        <strong>{{ $f->nombre }}</strong>
                    </td>
                    
                    <td>{{ $f->temperatura }}°C</td>
                    <td>{{ $f->tiempo }} hrs</td>
                    <td>
                        @if($f->trashed())
                            <span class="status-trash">Eliminado Lógico</span>
                        @else
                            <span class="status">Activo</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>