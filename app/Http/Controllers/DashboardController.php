<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Customer;
use App\Models\Stock;
use App\Models\Expense;
use App\Models\Receipt;
use App\Models\Process;
use App\Models\Control;
use App\Models\Input;


use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request){
        $fecha_inicio = $request->input('fecha_inicio');
        $fecha_fin = $request->input('fecha_fin');

        // Filtro de fechas para consultas
        $dateFilter = function($query) use ($fecha_inicio, $fecha_fin) {
            if ($fecha_inicio && $fecha_fin) {
                $query->whereDate('created_at', '>=', $fecha_inicio)
                      ->whereDate('created_at', '<=', $fecha_fin);
            }
        };
        $totalproduct = Product::where(function($q) use ($dateFilter) { $dateFilter($q); })->count();
        $totalsupplier = Supplier::where(function($q) use ($dateFilter) { $dateFilter($q); })->count();
        $totaluser = User::where(function($q) use ($dateFilter) { $dateFilter($q); })->count();
        $totalcustomer = Customer::where(function($q) use ($dateFilter) { $dateFilter($q); })->count();


        $totales = \DB::table('expenses')
            ->join('receipts', 'expenses.id', '=', 'receipts.id_expense')
            ->select('receipts.receipt_type', 'expenses.motion', \DB::raw('SUM(receipts.total) as total'))
            ->when($fecha_inicio && $fecha_fin, function($q) use ($fecha_inicio, $fecha_fin) {
                $q->whereDate('expenses.created_at', '>=', $fecha_inicio)
                  ->whereDate('expenses.created_at', '<=', $fecha_fin);
            })
            ->groupBy('receipts.receipt_type', 'expenses.motion')
            ->get();

        // Prepara los datos para el gráfico
        $tipos = $totales->pluck('receipt_type')->unique()->values();
        $ingresos = [];
        $egresos = [];
        foreach ($tipos as $tipo) {
            $ingresos[] = $totales->firstWhere(fn($t) => $t->receipt_type == $tipo && $t->motion == 'Ingreso')->total ?? 0;
            $egresos[] = $totales->firstWhere(fn($t) => $t->receipt_type == $tipo && $t->motion == 'Egreso')->total ?? 0;
        }
        $egresosPorFecha = \DB::table('expenses')
            ->join('receipts', 'expenses.id', '=', 'receipts.id_expense')
            ->select(\DB::raw('DATE(expenses.created_at) as fecha'), \DB::raw('SUM(receipts.total) as total'))
            ->where('expenses.motion', 'Egreso')
            ->when($fecha_inicio && $fecha_fin, function($q) use ($fecha_inicio, $fecha_fin) {
                $q->whereDate('expenses.created_at', '>=', $fecha_inicio)
                  ->whereDate('expenses.created_at', '<=', $fecha_fin);
            })
            ->groupBy(\DB::raw('DATE(expenses.created_at)'))
            ->orderBy('fecha')
            ->get();

        $fechas = $egresosPorFecha->pluck('fecha');
        $totalesPorFecha = $egresosPorFecha->pluck('total');

        // Datos para el gráfico de distribución de stock por productos individuales
        $productosConStock = Product::with('stock')
            ->whereHas('stock')
            ->where(function($q) use ($dateFilter) { $dateFilter($q); })
            ->get()
            ->map(function($product) {
                return [
                    'nombre' => $product->name,
                    'codigo' => $product->code,
                    'stock' => $product->stock ? $product->stock->stock : 0
                ];
            })
            ->sortByDesc('stock')
            ->take(10);

        // Para el gráfico de pie individual de productos
        $productLabels = $productosConStock->map(function($product) {
            return $product['nombre'] . ' (' . $product['codigo'] . ')';
        })->values()->toArray();
        
        $productStockData = $productosConStock->pluck('stock')->values()->toArray();

        // Clasificar productos por categorías basadas en el stock (mantener para referencia)
        $distribucionStock = [
            'Alto' => $productosConStock->where('stock', '>', 50)->count(),
            'Medio' => $productosConStock->whereBetween('stock', [11, 50])->count(),
            'Bajo' => $productosConStock->whereBetween('stock', [1, 10])->count(),
            'Agotado' => $productosConStock->where('stock', 0)->count()
        ];

        // Para el gráfico de pie de categorías (si quieres mantenerlo)
        $stockLabels = array_keys($distribucionStock);
        $stockData = array_values($distribucionStock);

        // Datos para el gráfico de línea de ingresos y egresos mensuales
        $ingresosEgresosMensuales = \DB::table('expenses')
            ->join('receipts', 'expenses.id', '=', 'receipts.id_expense')
            ->select(
                \DB::raw('YEAR(expenses.created_at) as year'),
                \DB::raw('MONTH(expenses.created_at) as month'),
                'expenses.motion',
                \DB::raw('SUM(receipts.total) as total')
            )
            ->when($fecha_inicio && $fecha_fin, function($q) use ($fecha_inicio, $fecha_fin) {
                $q->whereDate('expenses.created_at', '>=', $fecha_inicio)
                  ->whereDate('expenses.created_at', '<=', $fecha_fin);
            })
            ->groupBy(\DB::raw('YEAR(expenses.created_at)'), \DB::raw('MONTH(expenses.created_at)'), 'expenses.motion')
            ->orderBy(\DB::raw('YEAR(expenses.created_at)'))
            ->orderBy(\DB::raw('MONTH(expenses.created_at)'))
            ->get();

        // Preparar datos para los últimos 6 meses
        $meses = [];
        $ingresosData = [];
        $egresosData = [];
        
        // Crear array de los últimos 6 meses
        for ($i = 5; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $mesKey = $fecha->format('Y-m');
            $mesNombre = $fecha->locale('es')->format('M');
            
            $meses[] = ucfirst($mesNombre);
            
            // Buscar ingresos para este mes
            $ingreso = $ingresosEgresosMensuales->first(function($item) use ($fecha) {
                return $item->year == $fecha->year && 
                       $item->month == $fecha->month && 
                       $item->motion == 'Ingreso';
            });
            
            // Buscar egresos para este mes
            $egreso = $ingresosEgresosMensuales->first(function($item) use ($fecha) {
                return $item->year == $fecha->year && 
                       $item->month == $fecha->month && 
                       $item->motion == 'Egreso';
            });
            
            $ingresosData[] = $ingreso ? (float)$ingreso->total : 0;
            $egresosData[] = $egreso ? (float)$egreso->total : 0;
        }

        // Datos para las tablas de registros recientes
        // Últimos 10 ingresos
        $ultimosIngresos = Expense::with(['receipts'])
            ->where('motion', 'Ingreso')
            ->when($fecha_inicio && $fecha_fin, function($q) use ($fecha_inicio, $fecha_fin) {
                $q->whereDate('created_at', '>=', $fecha_inicio)
                  ->whereDate('created_at', '<=', $fecha_fin);
            })
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $ultimosEgresos = Expense::with(['receipts'])
            ->where('motion', 'Egreso')
            ->when($fecha_inicio && $fecha_fin, function($q) use ($fecha_inicio, $fecha_fin) {
                $q->whereDate('created_at', '>=', $fecha_inicio)
                  ->whereDate('created_at', '<=', $fecha_fin);
            })
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $historialActividades = Process::when($fecha_inicio && $fecha_fin, function($q) use ($fecha_inicio, $fecha_fin) {
                $q->whereDate('created_at', '>=', $fecha_inicio)
                  ->whereDate('created_at', '<=', $fecha_fin);
            })
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Datos para las tarjetas del mes actual
        // Si hay filtro de fechas, usarlo; si no, mostrar mes actual
        if ($fecha_inicio && $fecha_fin) {
                $ingresosMesActual = \DB::table('expenses')
                    ->join('receipts', 'expenses.id', '=', 'receipts.id_expense')
                    ->where('expenses.motion', 'Ingreso')
                    ->where('report', '1')
                    ->whereDate('expenses.created_at', '>=', $fecha_inicio)
                    ->whereDate('expenses.created_at', '<=', $fecha_fin)
                    ->where(function($q) {
                        $q->whereNull('receipts.anulado')
                        ->orWhere('receipts.anulado', '!=', 'Anulado');
                    })
                    ->whereNotIn('receipts.serie', ['FC01', 'BC01'])
                    ->sum('receipts.total');

                $egresosMesActual = \DB::table('expenses')
                    ->join('receipts', 'expenses.id', '=', 'receipts.id_expense')
                    ->where('expenses.motion', 'Egreso')
                    ->where('report', '1')
                    ->whereDate('expenses.created_at', '>=', $fecha_inicio)
                    ->whereDate('expenses.created_at', '<=', $fecha_fin)
                    ->where(function($q) {
                        $q->whereNull('receipts.anulado')
                        ->orWhere('receipts.anulado', '!=', 'Anulado');
                    })
                    ->sum('receipts.total');

                $productosConInsumos = Product::whereHas('inputs')
                    ->whereDate('created_at', '>=', $fecha_inicio)
                    ->whereDate('created_at', '<=', $fecha_fin)
                    ->count();
            } else {
                $ingresosMesActual = \DB::table('expenses')
                    ->join('receipts', 'expenses.id', '=', 'receipts.id_expense')
                    ->where('expenses.motion', 'Ingreso')
                    ->where('report', '1')
                    ->whereDate('expenses.date', '>=', '2024-01-01')
                    ->whereDate('expenses.date', '<=', now()->toDateString())
                    ->where(function($q) {
                        $q->whereNull('receipts.anulado')
                        ->orWhere('receipts.anulado', '!=', 'Anulado');
                    })
                    ->whereNotIn('receipts.serie', ['FC01', 'BC01'])
                    ->sum('receipts.total');

                $egresosMesActual = \DB::table('expenses')
                    ->join('receipts', 'expenses.id', '=', 'receipts.id_expense')
                    ->where('expenses.motion', 'Egreso')
                    ->where('report', '1')
                    ->whereDate('expenses.date', '>=', '2024-01-01')
                    ->whereDate('expenses.date', '<=', now()->toDateString())
                    ->where(function($q) {
                        $q->whereNull('receipts.anulado')
                        ->orWhere('receipts.anulado', '!=', 'Anulado');
                    })
                    ->sum('receipts.total');



            $productosConInsumos = Product::whereHas('inputs')
                ->count();
        }

        // Datos para el gráfico de ondas de insumos por producto
        $insumosProductos = \DB::table('inputs')
            ->join('products', 'inputs.id_product', '=', 'products.id')
            ->select('products.name', 'products.code', \DB::raw('SUM(inputs.amount) as total_insumos'))
            ->when($fecha_inicio && $fecha_fin, function($q) use ($fecha_inicio, $fecha_fin) {
                $q->whereDate('inputs.created_at', '>=', $fecha_inicio)
                  ->whereDate('inputs.created_at', '<=', $fecha_fin);
            })
            ->groupBy('products.id', 'products.name', 'products.code')
            ->orderBy('total_insumos', 'desc')
            ->take(8)
            ->get();

        $insumosLabels = $insumosProductos->map(function($item) {
            return $item->name . ' (' . $item->code . ')';
        })->toArray();

        $insumosData = $insumosProductos->pluck('total_insumos')->toArray();

        return view('index',[
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin' => $fecha_fin,
            'totalproducto'=>$totalproduct,
            'totalsupplier'=>$totalsupplier,
            'totaluser'=>$totaluser,
            'totalcustomer'=>$totalcustomer,
            'distribucionStock' => $distribucionStock,
            'productosConStock' => $productosConStock,
            'stockLabels' => $stockLabels,
            'stockData' => $stockData,
            'productLabels' => $productLabels,
            'productStockData' => $productStockData,
            'meses' => $meses,
            'ingresosData' => $ingresosData,
            'egresosData' => $egresosData,
            'ultimosIngresos' => $ultimosIngresos,
            'ultimosEgresos' => $ultimosEgresos,
            'historialActividades' => $historialActividades,
            'ingresosMesActual' => $ingresosMesActual,
            'egresosMesActual' => $egresosMesActual,
            'productosConInsumos' => $productosConInsumos,
            'insumosLabels' => $insumosLabels,
            'insumosData' => $insumosData,
            'tipos'=>$tipos,
            'ingresos'=>$ingresos,
            'egresos'=>$egresos,
            'fechas'=>$fechas,
            'totalesPorFecha'=>$totalesPorFecha
        ]);
    }
}
