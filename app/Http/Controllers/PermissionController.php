<?php

namespace App\Http\Controllers;
use App\Models\Permission;
use Illuminate\Http\Request;
use App\Models\Process;
use Illuminate\Support\Facades\Auth;

class PermissionController extends Controller
{
   public function index()
   {
       // This method can be used to list all permissions
       return view('Permissions.index');
   }
    public function store(Request $request)
    {
        $rol = $request->rol;
        $permisos = $request->permisos;

        foreach ($permisos as $modulo => $acciones) {
            Permission::updateOrCreate(
                ['rol' => $rol, 'modulo' => $modulo],
                [
                    'mostrar'   => $acciones['mostrar'] ?? 0,
                    'eliminar'  => $acciones['eliminar'] ?? 0,
                    'editar'    => $acciones['editar'] ?? 0,
                    'registrar' => $acciones['registrar'] ?? 0,
                    'reporte'   => $acciones['reporte'] ?? 0,
                ]
            );
        }
        // Registrar el proceso de guardado de permisos
        Process::create([
            'description' => 'Edito permisos usuarios',
            'modulo' => 'Permisos',
            'codigo_modulo' => $rol,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json(['message' => 'Permisos guardados correctamente']);
    }

    public function getByRole(Request $request)
    {
        $rol = $request->rol;
        $permisos = Permission::where('rol', $rol)->get();

        $result = [];
        foreach ($permisos as $permiso) {
            $result[$permiso->modulo] = [
                'mostrar'   => $permiso->mostrar,
                'eliminar'  => $permiso->eliminar,
                'editar'    => $permiso->editar,
                'registrar' => $permiso->registrar,
                'reporte'   => $permiso->reporte,
            ];
        }

        return response()->json(['permisos' => $result]);
    }

}
