<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fruta;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf as PDF; 
// CORRECCIÓN 1: Importamos la clase Auth para que VS Code reconozca el inicio de sesión sin líneas rojas
use Illuminate\Support\Facades\Auth;

class FrutaAvanzadoController extends Controller
{
    // Listado Principal (Muestra registros activos y eliminados lógicos para el Admin)
    public function index()
    {
        // CORRECCIÓN 2: Usamos Auth::check() y Auth::user() en lugar de auth()
        if (Auth::check() && Auth::user()->rol == 'Administrador') {
            // El admin ve activos y también los que tienen Soft Delete
            $frutas = Fruta::withTrashed()->get();
        } else {
            // El invitado solo ve los activos
            $frutas = Fruta::all();
        }
        return view('admin.frutas', compact('frutas'));
    }

    // Registro Seguro con Validación Rigurosa de Archivos (Versión Corregida)
    public function store(Request $request)
    {
        // 1. 💾 VALIDACIÓN RIGUROSA: Límites ampliados para evitar errores de archivos pesados de cámaras móviles
        $request->validate([
            'nombre'      => 'required|string|min:3|max:50',
            'temperatura' => 'required|numeric|min:30|max:90',
            'tiempo'      => 'required|numeric|min:1',
            'imagen'      => 'required|image|mimes:jpeg,png,jpg,webp|max:10240', // 📸 Permitir hasta 10MB y formato webp
            'ficha_pdf'   => 'nullable|mimes:pdf|max:20480' // 📄 Permitir Fichas técnicas PDF de hasta 20MB
        ]);

        // 2. Instanciamos el modelo de forma limpia
        $fruta = new Fruta();
        $fruta->nombre      = $request->nombre;
        $fruta->temperatura = $request->temperatura;
        $fruta->tiempo      = $request->tiempo;

        // 💧 LE ASIGNAMOS UN VALOR POR DEFECTO AQUÍ:
        $fruta->estado_humedad = 'Pendiente de lectura'; 

        // 3. Procesar y subir imagen al disco local público (Bloque duplicado limpiado)
        if ($request->hasFile('imagen')) {
            $fruta->imagen = $request->file('imagen')->store('imagenes_frutas', 'public');
        }

        // 4. Procesar y subir PDF opcional
        if ($request->hasFile('ficha_pdf')) {
            $fruta->ficha_pdf = $request->file('ficha_pdf')->store('documentos', 'public');
        }

        // 5. 🔥 GUARDADO OBLIGATORIO EN LA BASE DE DATOS
        $fruta->save();

        // 6. Redireccionar al panel actualizando el listado con un mensaje de éxito
        return back()->with('exito', 'Lote de fruta registrado con éxito en el sistema solar.');
    }

    // Eliminación Lógica (Soft Delete)
    public function softDelete($id)
    {
        $fruta = Fruta::findOrFail($id);
        $fruta->delete(); // Al usar el Trait SoftDeletes, solo cambia la fecha en 'deleted_at'
        return back()->with('exito', 'Registro enviado a la papelera (Eliminación Lógica).');
    }

    // Restaurar Registro Eliminado Lógicamente
    public function restore($id)
    {
        $fruta = Fruta::onlyTrashed()->findOrFail($id);
        $fruta->restore();
        return back()->with('exito', 'Registro restaurado con éxito.');
    }

    // Eliminación Física (Hard Delete)
    public function hardDelete($id)
    {
        $fruta = Fruta::withTrashed()->findOrFail($id);
        
        // CORRECCIÓN 3: Arreglado el error de dedo de "$futa" a "$fruta" con su "r" correspondiente
        if($fruta->imagen) { Storage::disk('public')->delete($fruta->imagen); }
        if($fruta->ficha_pdf) { Storage::disk('public')->delete($fruta->ficha_pdf); }

        $fruta->forceDelete(); // Borrado permanente de la base de datos
        return back()->with('exito', 'Registro destruido permanentemente de la BD.');
    }

    // Generación de Reporte PDF
    public function exportarPDF()
    {
        $frutas = Fruta::withTrashed()->get();
        // Carga una vista html y la convierte en descarga PDF
        $pdf = PDF::loadView('admin.reporte_pdf', compact('frutas'));
        return $pdf->download('reporte-deshidratador.pdf');
    }


    // Reporte de Frutas en EXCEL (¡CORREGIDO CON CORRELATIVOS Y "Nro"!)
    public function exportarExcel()
    {
        // Trae solo los registros activos (excluye eliminados lógicos)
        $frutas = Fruta::all(); 
        
        $fileName = 'reporte-frutas-' . date('Y-m-d') . '.xls';

        $headers = [
            "Content-type"        => "application/vnd.ms-excel",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($frutas) {
            echo '<?xml version="1.0" encoding="UTF-8"?>';
            echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
            echo '<Worksheet ss:Name="Frutas"><Table>';
            
            // Encabezados del documento
            echo '<Row>';
            echo '<Cell><Data ss:Type="String">Nro</Data></Cell>'; // 🚩 Cambiado de ID o Muestra a Nro
            echo '<Cell><Data ss:Type="String">Nombre de la Fruta</Data></Cell>';
            echo '<Cell><Data ss:Type="String">Temperatura (°C)</Data></Cell>';
            echo '<Cell><Data ss:Type="String">Tiempo (Hrs)</Data></Cell>';
            echo '<Cell><Data ss:Type="String">Estado</Data></Cell>';
            echo '</Row>';

            // Inicializamos el contador correlativo en 1
            $numero = 1;

            // Datos de la tabla
            foreach ($frutas as $f) {
                echo '<Row>';
                echo '<Cell><Data ss:Type="Number">'.$numero.'</Data></Cell>'; // 🟢 Correlativo continuo (1, 2, 3...)
                echo '<Cell><Data ss:Type="String">'.$f->nombre.'</Data></Cell>';
                echo '<Cell><Data ss:Type="Number">'.$f->temperatura.'</Data></Cell>';
                echo '<Cell><Data ss:Type="Number">'.$f->tiempo.'</Data></Cell>';
                echo '<Cell><Data ss:Type="String">'.($f->estado_humedad ?? 'Activo').'</Data></Cell>';
                echo '</Row>';

                $numero++; // Incrementa de uno en uno seguido
            }

            echo '</Table></Worksheet></Workbook>';
        };

        return response()->stream($callback, 200, $headers);
    }


    // ✏️ 1. MUESTRA EL FORMULARIO CON LOS DATOS DE LA FRUTA SELECCIONADA (ADMIN)
    public function edit($id)
    {
        $fruta = Fruta::findOrFail($id);
        return view('admin.editar_fruta', compact('fruta'));
    }

    // ACTUALIZACIÓN COMPLETA DE REGISTROS (ADMIN)
    public function update(Request $request, $id)
    {
        // 🚀 LÍMITES AMPLIADOS: 'imagen' hasta 10MB (10240 KB) y 'ficha_pdf' hasta 20MB (20480 KB)
        $request->validate([
            'nombre'      => 'required|string|min:3|max:50',
            'temperatura' => 'required|numeric',
            'tiempo'      => 'required|numeric|min:1',
            'imagen'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240', 
            'ficha_pdf'   => 'nullable|mimes:pdf|max:20480' 
        ]);

        $fruta = Fruta::findOrFail($id);
        
        // 💾 Mantenemos tus nombres de campos exactos según tus capturas
        $fruta->nombre      = $request->nombre;
        $fruta->temperatura = $request->temperatura; 
        $fruta->tiempo      = $request->tiempo;      

        // Procesar nueva Imagen (si el usuario seleccionó una)
        if ($request->hasFile('imagen')) {
            if ($fruta->imagen) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($fruta->imagen);
            }
            $fruta->imagen = $request->file('imagen')->store('imagenes_frutas', 'public');
        }

        // Procesar nueva Ficha PDF (si el usuario seleccionó una)
        if ($request->hasFile('ficha_pdf')) {
            if ($fruta->ficha_pdf) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($fruta->ficha_pdf);
            }
            $fruta->ficha_pdf = $request->file('ficha_pdf')->store('documentos', 'public');
        }
        
        $fruta->save();

        return redirect()->route('dashboard')->with('exito', 'Lote actualizado con éxito aportando soporte para archivos pesados.');
    }

    // ✏️ 2. MUESTRA EL FORMULARIO DE SUBIDA DE ARCHIVOS (EXCLUSIVO INVITADO / PERSONAL)
    public function editArchivosInvitado($id)
    {
        $fruta = Fruta::findOrFail($id);
        return view('admin.subir_archivos_invitado', compact('fruta'));
    }

    // 💾 VERIFICACIÓN DEL TAMAÑO Y VALIDACIÓN DE ARCHIVOS (EXCLUSIVO INVITADO / PERSONAL)
    public function updateArchivosInvitado(Request $request, $id)
    {
        // Validación rigurosa: Verifica extensiones y tamaños máximos permitidos (10MB Imagen y 20MB PDF)
        $request->validate([
            'imagen'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240', 
            'ficha_pdf' => 'nullable|mimes:pdf|max:20480' 
        ]);

        $fruta = Fruta::findOrFail($id);
        
        // Procesar nueva Imagen (Reemplaza y elimina el archivo anterior si existía para no llenar el disco)
        if ($request->hasFile('imagen')) {
            if ($fruta->imagen) {
                Storage::disk('public')->delete($fruta->imagen);
            }
            $fruta->imagen = $request->file('imagen')->store('imagenes_frutas', 'public');
        }

        // Procesar nueva Ficha Técnica en PDF (Reemplaza y elimina el documento anterior)
        if ($request->hasFile('ficha_pdf')) {
            if ($fruta->ficha_pdf) {
                Storage::disk('public')->delete($fruta->ficha_pdf);
            }
            $fruta->ficha_pdf = $request->file('ficha_pdf')->store('documentos', 'public');
        }
        
        // Guarda únicamente las modificaciones multimedia en la base de datos
        $fruta->save();

        return redirect()->route('dashboard')->with('exito', 'Archivos adjuntos (Imagen/PDF) guardados y validados con éxito.');
    }
}