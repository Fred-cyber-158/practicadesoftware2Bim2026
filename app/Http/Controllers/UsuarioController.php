<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth; // 👈 ¡AÑADE ESTA LÍNEA AQUÍ!

class UsuarioController extends Controller
{
    // Listar todos los usuarios
    public function index()
    {
        $usuarios = User::all();
        return view('admin.usuarios', compact('usuarios'));
    }

    // Guardar un nuevo usuario con contraseña encriptada
    public function store(Request $request)
    {
        $request->validate([
            // Permite registrar nombres completos con espacios correctamente
            'name'     => 'required|string|min:3|max:100', 
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'rol'      => 'required|string' // Recibe 'Administrador' o 'Invitado'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password), 
            'rol'      => $request->rol,
        ]);

        return back()->with('exito_usuario', 'Nuevo personal registrado exitosamente.');
    }

    // Eliminar un usuario (Físico, evitando que el Admin se borre a sí mismo)
    public function destroy($id)
    {
        $usuario = User::findOrFail($id);

        // Usamos Auth::id() que es directo, limpio y elimina el "warning" del editor
        if (Auth::id() == $usuario->id) {
            return back()->with('error_usuario', 'No puedes eliminar tu propia cuenta de usuario en sesión.');
        }

        $usuario->delete();
        return back()->with('exito_usuario', 'Usuario eliminado del sistema correctamente.');
    }

    // Reporte de Usuarios en PDF (El cambio de ID a Nro se edita en la vista: admin.reporte_usuarios_pdf)
    public function exportarPDF()
    {
        $usuarios = User::all();
        $pdf = Pdf::loadView('admin.reporte_usuarios_pdf', compact('usuarios'));
        return $pdf->download('reporte-usuarios.pdf');
    }

    // Reporte de Usuarios en EXCEL (¡CORREGIDO CON CORRELATIVOS Y "Nro"!)
    public function exportarExcel()
    {
        $usuarios = User::all();
        // 📋 CAMBIAMOS LA EXTENSIÓN A .xls AQUÍ:
        $fileName = 'reporte-usuarios-' . date('Y-m-d') . '.xls';

        $headers = [
            "Content-type"        => "application/vnd.ms-excel",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($usuarios) {
            echo '<?xml version="1.0" encoding="UTF-8"?>';
            echo '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
            echo '<Worksheet ss:Name="Usuarios"><Table>';
            
            // Encabezados
            echo '<Row>';
            echo '<Cell><Data ss:Type="String">Nro</Data></Cell>'; // 🚩 Cambiado de ID a Nro
            echo '<Cell><Data ss:Type="String">Nombre Completo</Data></Cell>';
            echo '<Cell><Data ss:Type="String">Correo Electronico</Data></Cell>';
            echo '<Cell><Data ss:Type="String">Rol Asignado</Data></Cell>';
            echo '</Row>';

            // Inicializamos el contador correlativo en 1
            $numero = 1;

            // Datos
            foreach ($usuarios as $u) {
                echo '<Row>';
                echo '<Cell><Data ss:Type="Number">'.$numero.'</Data></Cell>'; // 🟢 Imprime el número correlativo continuo (1, 2, 3...)
                echo '<Cell><Data ss:Type="String">'.$u->name.'</Data></Cell>';
                echo '<Cell><Data ss:Type="String">'.$u->email.'</Data></Cell>';
                echo '<Cell><Data ss:Type="String">'.$u->rol.'</Data></Cell>';
                echo '</Row>';

                $numero++; // Incrementamos de 1 en 1 de forma consecutiva
            }

            echo '</Table></Worksheet></Workbook>';
        };

        return response()->stream($callback, 200, $headers);
    }

    // ✏️ 1. MUESTRA EL FORMULARIO CON LOS DATOS DEL USUARIO SELECCIONADO
    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        return view('admin.editar_usuario', compact('usuario'));
    }

    // ✏️ 2. PROCESA LOS CAMBIOS Y LOS GUARDA EN LA BASE DE DATOS
    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);

        // Validamos los datos resguardando que acepte espacios y nombres largos
        $request->validate([
            'name'     => 'required|string|min:3|max:100',
            'email'    => 'required|email|unique:users,email,' . $usuario->id,
            'rol'      => 'required|string',
            'password' => 'nullable|string|min:6' // Opcional
        ]);

        $usuario->name  = $request->name;
        $usuario->email = $request->email;
        $usuario->rol   = $request->rol;

        // Cifrar nueva contraseña si fue ingresada en el formulario
        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }

        $usuario->save();

        // Te redirige a la lista de usuarios mostrando el mensaje
        return redirect()->route('usuarios.index')->with('exito_usuario', 'Usuario actualizado con éxito.');
    }
}