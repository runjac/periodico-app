<?php

namespace App\Http\Controllers;

use App\Models\Process;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;



class ProcessController extends Controller
{
    public function index()
    {
        $processes = Process::orderBy('created_at', 'desc')->get();
        return view('historial.index', compact('processes'));
    }

    public function destroy($id)
    {
        try {
            $process = Process::findOrFail($id);
            $process->delete();

            // Si es una petición AJAX, devolver JSON
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Proceso eliminado correctamente.'
                ]);
            }

            return redirect()->route('Processes.index')->with('success', 'Proceso eliminado correctamente.');
        } catch (\Exception $e) {
            Log::error('Error al eliminar proceso: ' . $e->getMessage());

            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al eliminar el proceso.'
                ], 500);
            }

            return redirect()->route('Processes.index')->with('error', 'Error al eliminar el proceso.');
        }
    }

    public function destroyMultiple(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:processes,id'
        ]);

        try {
            DB::beginTransaction();

            $deletedCount = Process::whereIn('id', $request->ids)->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Se eliminaron {$deletedCount} registro(s) correctamente."
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al eliminar múltiples procesos: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar los registros seleccionados.'
            ], 500);
        }
    }

    /**
     * Exportar procesos a PDF
     */
    public function exportPdf(Request $request)
    {
        $query = Process::orderBy('created_at', 'desc');
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('modulo', 'like', "%{$search}%")
                  ->orWhere('codigo_modulo', 'like', "%{$search}%")
                  ->orWhere('user', 'like', "%{$search}%");
            });
        }
        
        $processes = $query->get();
        $pdf = Pdf::loadView('historial.pdf', ['processes' => $processes]);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('historial_procesos_' . date('Y-m-d') . '.pdf');
    }

    /**
     * Exportar procesos a Excel/CSV
     */
    public function exportExcel(Request $request)
    {
        $query = Process::orderBy('created_at', 'desc');
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('modulo', 'like', "%{$search}%")
                  ->orWhere('codigo_modulo', 'like', "%{$search}%")
                  ->orWhere('user', 'like', "%{$search}%");
            });
        }
        
        $processes = $query->get();
        
        // Crear el contenido CSV
        $csv = "ID,Descripción,Módulo,Código del Módulo,Usuario,Fecha\n";
        foreach ($processes as $process) {
            $csv .= "{$process->id},";
            $csv .= "\"" . str_replace('"', '""', $process->description) . "\",";
            $csv .= "\"" . str_replace('"', '""', $process->modulo) . "\",";
            $csv .= "\"{$process->codigo_modulo}\",";
            $csv .= "\"" . str_replace('"', '""', $process->user) . "\",";
            $csv .= "\"" . ($process->created_at ? $process->created_at->format('d/m/Y H:i') : '') . "\"\n";
        }
        
        $filename = 'historial_procesos_' . date('Y-m-d') . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Transfer-Encoding', 'binary');
    }
}
