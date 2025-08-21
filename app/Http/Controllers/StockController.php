<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class StockController extends Controller
{
    public function index(){
        $stocks=Stock::with('product')->get();
        return view('stock.index',[
            'stocks'=>$stocks,
        ]);
    }

    public function show($id)
    {
        // Movimientos de entrada (inputs)
        $inputs = DB::table('inputs')
            ->join('controls', 'inputs.id_control', '=', 'controls.id')
            ->select(
                'controls.date as fecha',
                'inputs.amount as cantidad',
                'inputs.stock as stock',
                DB::raw("'controls' as origen")
            )
            ->where('inputs.id_product', $id);

        // Movimientos de salida (purchased_products)
        $outputs = DB::table('purchased_products')
            ->join('receipts', 'purchased_products.id_receipt', '=', 'receipts.id')
            ->join('expenses', 'receipts.id_expense', '=', 'expenses.id')
            ->select(
                'expenses.date as fecha',
                'purchased_products.quantity as cantidad',
                'purchased_products.stock as stock',
                DB::raw("'receipts' as origen")
            )
            ->where('purchased_products.id_product', $id);

        // Unimos ambos movimientos y los ordenamos por fecha descendente
        $movimientos = $inputs->unionAll($outputs)
            ->orderBy('fecha', 'desc')
            ->get();

        return response()->json($movimientos);
    }

    public function exportPdf(Request $request)
    {
        $query = Stock::with('product')->where('stock', '>', 0)->whereHas('product');
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('product', function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }
        
        $stocks = $query->get();
        $pdf = Pdf::loadView('stock.pdf', ['stocks' => $stocks]);
        return $pdf->download('lista_stock.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Stock::with('product')->where('stock', '>', 0)->whereHas('product');
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('product', function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }
        
        $stocks = $query->get();
        
        // Crear el contenido CSV
        $csv = "Código,Producto,Stock\n";
        foreach ($stocks as $stock) {
            if ($stock->product) {
                $csv .= "\"{$stock->product->code}\",";
                $csv .= "\"{$stock->product->name}\",";
                $csv .= "{$stock->stock}\n";
            }
        }
        
        $filename = 'stock_' . date('Y-m-d') . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function exportHistorialPdf(Request $request)
    {
        $productId = $request->get('product_id');
        
        if (!$productId) {
            abort(400, 'Product ID is required');
        }

        $product = Product::findOrFail($productId);
        
        // Movimientos de entrada (inputs)
        $inputs = DB::table('inputs')
            ->join('controls', 'inputs.id_control', '=', 'controls.id')
            ->select(
                'controls.date as fecha',
                'inputs.amount as cantidad',
                'inputs.stock as stock',
                DB::raw("'controls' as origen"),
                DB::raw("'Entrada' as movimiento")
            )
            ->where('inputs.id_product', $productId);

        // Movimientos de salida (purchased_products)
        $outputs = DB::table('purchased_products')
            ->join('receipts', 'purchased_products.id_receipt', '=', 'receipts.id')
            ->join('expenses', 'receipts.id_expense', '=', 'expenses.id')
            ->select(
                'expenses.date as fecha',
                'purchased_products.quantity as cantidad',
                'purchased_products.stock as stock',
                DB::raw("'receipts' as origen"),
                DB::raw("'Salida' as movimiento")
            )
            ->where('purchased_products.id_product', $productId);

        // Unimos ambos movimientos y los ordenamos por fecha descendente
        $historial = $inputs->unionAll($outputs)
            ->orderBy('fecha', 'desc')
            ->get()
            ->map(function($item) {
                $item->fecha = \Carbon\Carbon::parse($item->fecha)->format('d/m/Y H:i');
                return $item;
            });

        $pdf = Pdf::loadView('stock.historial-pdf', [
            'historial' => $historial,
            'product' => $product
        ]);
        
        return $pdf->download('historial_stock_' . $product->name . '.pdf');
    }

    public function exportHistorialExcel(Request $request)
    {
        $productId = $request->get('product_id');
        
        if (!$productId) {
            abort(400, 'Product ID is required');
        }

        $product = Product::findOrFail($productId);
        
        // Movimientos de entrada (inputs)
        $inputs = DB::table('inputs')
            ->join('controls', 'inputs.id_control', '=', 'controls.id')
            ->select(
                'controls.date as fecha',
                'inputs.amount as cantidad',
                'inputs.stock as stock',
                DB::raw("'controls' as origen"),
                DB::raw("'Entrada' as movimiento")
            )
            ->where('inputs.id_product', $productId);

        // Movimientos de salida (purchased_products)
        $outputs = DB::table('purchased_products')
            ->join('receipts', 'purchased_products.id_receipt', '=', 'receipts.id')
            ->join('expenses', 'receipts.id_expense', '=', 'expenses.id')
            ->select(
                'expenses.date as fecha',
                'purchased_products.quantity as cantidad',
                'purchased_products.stock as stock',
                DB::raw("'receipts' as origen"),
                DB::raw("'Salida' as movimiento")
            )
            ->where('purchased_products.id_product', $productId);

        // Unimos ambos movimientos y los ordenamos por fecha descendente
        $historial = $inputs->unionAll($outputs)
            ->orderBy('fecha', 'desc')
            ->get()
            ->map(function($item) {
                $item->fecha = \Carbon\Carbon::parse($item->fecha)->format('d/m/Y H:i');
                return $item;
            });

        // Crear el contenido CSV
        $csv = "Fecha,Cantidad,Stock,Movimiento\n";
        foreach ($historial as $item) {
            $csv .= "\"{$item->fecha}\",";
            $csv .= "{$item->cantidad},";
            $csv .= "{$item->stock},";
            $csv .= "\"{$item->movimiento}\"\n";
        }
        
        $filename = 'historial_stock_' . $product->name . '_' . date('Y-m-d') . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function edit($id)
    {
        $stock = Stock::findOrFail($id);
        return response()->json($stock);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|numeric|min:0',
        ],[
            'stock.required' => 'El campo stock es obligatorio.',
            'stock.numeric' => 'El campo stock debe ser un número.',
            'stock.min' => 'El campo stock no puede ser negativo.',
        ]); 
        $stock = Stock::findOrFail($id);
        $stock->stock = $request->input('stock');
        $stock->save();

        
        return response()->json(['message' => 'Stock actualizado correctamente']);
    }

}


