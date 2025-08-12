<?php

namespace App\Http\Controllers;
use App\Models\Product;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use App\Models\Process;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    public function index(){
        $products=Product::all();
        
        return view('products.index',[
            'products'=>$products,
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'code' => 'required|string|max:255',
            'name' => 'required|string|max:255|unique:products,name',
            'description' => 'nullable|string|max:255',
        ], [
            'code.required' => 'El código del producto es obligatorio.',
            'name.required' => 'El nombre del producto es obligatorio.',
            'name.unique' => 'Este nombre ya está registrado.',
        ]);

        // Si el código ya existe, generar uno nuevo usando consultarCodeProducto
        if (Product::where('code', $validatedData['code'])->exists()) {
            // Obtener nuevo código
            $ultimo = Product::where('code', 'like', 'prod-%')
                ->orderByRaw("CAST(SUBSTRING(code, 6) AS UNSIGNED) DESC")
                ->first();

            if ($ultimo) {
                $num = intval(substr($ultimo->code, 5)) + 1;
            } else {
                $num = 1;
            }

            $nuevo = 'prod-' . str_pad($num, 2, '0', STR_PAD_LEFT);

            while (Product::where('code', $nuevo)->exists()) {
                $num++;
                $nuevo = 'prod-' . str_pad($num, 2, '0', STR_PAD_LEFT);
            }

            $validatedData['code'] = $nuevo;
        }

        $product = Product::create([
            'code' => $validatedData['code'],
            'name' => $validatedData['name'],
            'description' => $validatedData['description'],
        ]);

        Process::create([
            'description' => 'Registro un producto',
            'modulo' => 'Productos',
            'codigo_modulo' => $product->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json([
            'message' => 'Producto registrado con éxito',
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'code' => $product->code,
            ],
        ], 201);
    }

    public function show($id)
    {
        $products = Product::findOrFail($id);
        return response()->json($products);
    }

    public function update(Request $request)
    {
        $product = Product::findOrFail($request->id);

        $validatedData = $request->validate([
            'code' => 'required|string|max:255|unique:products,code,' . $product->id,
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'description' => 'nullable|string|max:255',
        ], [
            'code.required' => 'El código del producto es obligatorio.',
            'code.unique' => 'Este código ya está registrado.',
            'name.required' => 'El nombre del producto es obligatorio.',
            'name.unique' => 'Este nombre ya está registrado.',
        ]);

        $product->update([
            'code' => $validatedData['code'],
            'name' => $validatedData['name'],
            'description' => $validatedData['description'] ?? null,
        ]);

        Process::create([
            'description' => 'Actualizo un producto',
            'modulo' => 'Productos',
            'codigo_modulo' => $product->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json([
            'message' => 'Producto actualizado con éxito',
            'product' => $product,
        ], 200);
    }

    public function destroy($id)
    {
        $product = Product::with([
            'purchased_products.receipt.expense'
        ])->findOrFail($id);

        // Verificar si tiene relaciones
        if ($product->purchased_products()->exists()) {
            return response()->json([
            'message' => 'No se puede eliminar el producto porque tiene productos comprados en egresos.'
            ], 400);
        }

        $product->delete();

        Process::create([
            'description' => 'Elimino un producto',
            'modulo' => 'Productos',
            'codigo_modulo' => $product->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json(['message' => 'Producto eliminado correctamente'], 200);
    }

    public function consultarCodeProducto()
    {
        // Buscar el último código existente
        $ultimo = Product::where('code', 'like', 'prod-%')
            ->orderByRaw("CAST(SUBSTRING(code, 6) AS UNSIGNED) DESC")
            ->first();

        if ($ultimo) {
            $num = intval(substr($ultimo->code, 5)) + 1;
        } else {
            $num = 1;
        }

        $nuevo = 'prod-' . str_pad($num, 2, '0', STR_PAD_LEFT);

        // Verificar que no exista (por si acaso)
        while (Product::where('code', $nuevo)->exists()) {
            $num++;
            $nuevo = 'prod-' . str_pad($num, 2, '0', STR_PAD_LEFT);
        }

        return response()->json(['code' => $nuevo]);
    }

    public function exportPdf(Request $request)
    {
        $query = Product::query();
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $products = $query->get();
        $pdf = Pdf::loadView('products.pdf', ['products' => $products]);
        return $pdf->download('lista_productos.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Product::query();
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $products = $query->get();
        
        // Crear el contenido CSV
        $csv = "ID,Código,Nombre,Descripción\n";
        foreach ($products as $product) {
            $csv .= "{$product->id},";
            $csv .= "\"{$product->code}\",";
            $csv .= "\"{$product->name}\",";
            $csv .= "\"{$product->description}\"\n";
        }
        
        $filename = 'productos_' . date('Y-m-d') . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
