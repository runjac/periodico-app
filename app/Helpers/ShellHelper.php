<?php

namespace App\Helpers;

class ShellHelper
{
    /**
     * Alternativa a escapeshellarg cuando está deshabilitada
     * 
     * @param string $arg
     * @return string
     */
    public static function escapeShellArg($arg)
    {
        // Si la función original está disponible, úsala
        if (function_exists('escapeshellarg')) {
            return escapeshellarg($arg);
        }
        
        // Alternativa manual para Unix/Linux (tu caso con Apache)
        return "'" . str_replace("'", "'\"'\"'", $arg) . "'";
    }
    
    /**
     * Alternativa a escapeshellcmd cuando está deshabilitada
     * 
     * @param string $command
     * @return string
     */
    public static function escapeShellCmd($command)
    {
        if (function_exists('escapeshellcmd')) {
            return escapeshellcmd($command);
        }
        
        // Alternativa básica - escapar caracteres peligrosos
        $dangerous = ['&', ';', '`', '|', '*', '?', '~', '<', '>', '^', '(', ')', '[', ']', '{', '}', '$', '\\', "\x0A", "\xFF"];
        return str_replace($dangerous, '', $command);
    }
}

// Crear funciones globales si no existen
if (!function_exists('escapeshellarg')) {
    function escapeshellarg($arg) {
        return \App\Helpers\ShellHelper::escapeShellArg($arg);
    }
}

if (!function_exists('escapeshellcmd')) {
    function escapeshellcmd($command) {
        return \App\Helpers\ShellHelper::escapeShellCmd($command);
    }
}