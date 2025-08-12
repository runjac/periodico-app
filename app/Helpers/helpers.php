<?php
use App\Models\Permission;

if (!function_exists('tienePermiso')) {
    function tienePermiso($rol, $modulo, $accion)
    {
        $permiso = Permission::where('rol', $rol)
            ->where('modulo', $modulo)
            ->first();

        return $permiso && $permiso->$accion == 1;
    }
}