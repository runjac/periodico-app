<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Control;
use App\Models\Input;
use App\Models\Stock;
use App\Models\Expense;
use App\Models\PurchasedProduct;
use App\Models\Receipt;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Process;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;


class ControlController extends Controller
{
    
    public function index(){
        $products = Product::all();
        $controls = Control::with('inputs.product.stock')
                      ->orderBy('date', 'desc')
                      ->paginate(10); // Cambia a 1 por página para probar
    
        return view('controls.index', [
            'products' => $products,
            'controls' => $controls,
        ]);
    }

    public function getstock(Request $request)
    {
        
        $idProduct = $request->id_product;
        $idExpense = $request->id_expense;
        $idControl = $request->id_control;

        $input = Input::where('id_control', $idControl)
                  ->where('id_product', $idProduct)
                  ->with('product.stock')
                  ->first();

        if ($input) {
            return response()->json([
                'stock' => $input->product->stock->stock ?? 0,
                'quantity' => $input->amount,
                'total_price' => 0
            ]);
        }


        // Buscar el gasto con sus recibos, productos comprados, productos y stock
        $expense = Expense::with('receipts.purchasedProducts.product.stock')->find($idExpense);

        if ($expense && $expense->receipts) {
            foreach ($expense->receipts->purchasedProducts as $purchasedProduct) {
                if ($purchasedProduct->id_product == $idProduct) {
                    $producto = $purchasedProduct->product;
                    return response()->json([
                        'stock' => $producto->stock ? $producto->stock->stock : 0,
                        'quantity' => $purchasedProduct->quantity,
                        'total_price' => $purchasedProduct->total_price
                    ]);
                }
            }
        }
        

        $dato = DB::table('purchased_products')
            ->join('receipts', 'purchased_products.id_receipt', '=', 'receipts.id')
            ->join('products', 'products.id', '=', 'purchased_products.id_product')
            ->join('expenses', 'receipts.id_expense', '=', 'expenses.id')
            ->where('products.id', $idProduct)
            ->orderBy('expenses.date', 'desc')
            ->select(
                'products.name',
                'purchased_products.quantity',
                'purchased_products.total_price',
                'expenses.date'
            )
            ->first();

        // Si no hay coincidencia, solo devolver stock del producto
        $producto = Product::with('stock')->find($idProduct);

        if (!$producto) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }

        return response()->json([
            'stock' => $producto->stock ? $producto->stock->stock : 0,
            'quantity' => 0,
            'total_price' => 0,
            'dato' => $dato
            
        ]);
    }



    public function store(Request $request)
    {
      
        $validatedData = $request->validate([
            'date' => 'required|date|unique:controls,date',
            'productos' => 'required|array|min:1',
            'productos.*.id_product' => 'required|exists:products,id',
            'productos.*.amount' => 'required|integer|min:1'
        ], [
            'date.required' => 'La fecha es obligatoria.',
            'date.date' => 'La fecha no tiene un formato válido.',
            'date.unique' => 'Ya existe un registro con esta fecha.',
            'productos.required' => 'Debes agregar al menos un producto.',
            'productos.array' => 'El formato de los productos no es válido.',
            'productos.min' => 'Debe agregar al menos un producto.',
            'productos.*.id_product.required' => 'Debe seleccionar un producto.',
            'productos.*.id_product.exists' => 'El producto no existe.',
            'productos.*.amount.required' => 'Debe ingresar una cantidad.',
            'productos.*.amount.integer' => 'La cantidad debe ser un número entero.',
            'productos.*.amount.min' => 'La cantidad debe ser al menos 1.'
        ]);
    
        
        

        $control = Control::create([
            'date' => $validatedData['date'],
        ]);

        foreach ($validatedData['productos'] as $producto) {
            $stock = Stock::where('id_product', $producto['id_product'])->first();
        
            if ($stock) {
                $stock->decrement('stock', $producto['amount']);
            } else {
                $stock = Stock::create([
                    'id_product' => $producto['id_product'],
                    'stock' => 0 - $producto['amount']
                ]);
            }
        
            // Registrar en inputs con el stock actualizado
            Input::create([
                'id_product' => $producto['id_product'],
                'amount' => $producto['amount'],
                'id_control' => $control->id,
                'stock' => $stock->stock, // stock actual después del decremento
            ]);
        }
         Process::create([
            'description' => 'Registro un control de insumos',
            'modulo' => 'Control',
            'codigo_modulo' => $control->id,
            'id_user' => Auth::id(),
            'user' => Auth::user()->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Control de insumos registrado con éxito',
            'control' => $control,
        ]);
    }


    public function show($id)
    {
        $control = Control::with('inputs.product.stock')->find($id);
        
        return response()->json($control); 
    }
    
    
    public function update(Request $request, $id)
    {
        //dd($request->all());
        $control = Control::findOrFail($id);

        $validatedData = $request->validate([
            'date' => 'required|date|unique:controls,date,' . $control->id,
            'productos' => 'required|array|min:1',
            'productos.*.id_product' => 'required|exists:products,id',
            'productos.*.amount' => 'required|integer|min:0',
            'productos.*.stocktotal' => 'required|integer|min:0',
        ], [
            'date.required' => 'La fecha es obligatoria.',
            'date.date' => 'La fecha no tiene un formato válido.',
            'date.unique' => 'Ya existe un registro con esta fecha.',
            'productos.required' => 'Debes agregar al menos un producto.',
            'productos.array' => 'El formato de los productos no es válido.',
            'productos.min' => 'Debe agregar al menos un producto.',
            'productos.*.id_product.required' => 'Debe seleccionar un producto.',
            'productos.*.id_product.exists' => 'El producto no existe.',
            'productos.*.amount.required' => 'Debe ingresar una cantidad.',
            'productos.*.amount.integer' => 'La cantidad debe ser un número entero.',
            'productos.*.amount.min' => 'La cantidad debe ser al menos 1.'
        ]);



        // Actualizar la fecha
        $control->update([
           'date' => $validatedData['date']
        ]);

        // Recuperar los inputs anteriores y restablecer el stock
        $inputsAnteriores = Input::where('id_control', $control->id)->get();

        foreach ($inputsAnteriores as $inputAnterior) {
            $stock = Stock::where('id_product', $inputAnterior->id_product)->first();
            if ($stock) {
                $stock->increment('stock', $inputAnterior->amount);
            }
        }

        //eliminar todo los input relacionado con control
        Input::where('id_control', $control->id)->delete();


        foreach ($validatedData['productos'] as $producto) {

            // Se busca el primer registro donde la columna id_product sea igual al id_product que viene en el arreglo $producto.
            $stock = Stock::where('id_product', $producto['id_product'])->first();
        
            if ($stock) {
                $stock->decrement('stock', $producto['amount']); 
            }
            
        
            // Registrar en inputs con el stock actualizado
            if (!empty($producto['amount']) && $producto['amount'] != 0) {
                Input::create([
                    'id_product' => $producto['id_product'],
                    'amount' => $producto['amount'],
                    'id_control' => $control->id,
                    'stock' => $stock->stock, // stock actual después del decremento
                ]);
            }            
            
        }
        Process::create([
            'description' => 'Actualizó un control de insumos',
            'modulo' => 'Control',
            'codigo_modulo' => $control->id,
            'id_user' => Auth::id(),
            'user' => Auth::user()->name,
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Control de insumos actualizado con éxito',
            'control' => $control,
        ]);
    }


    public function destroy($id)
    {
        //se obtiene los datos del control el primer registro
        $control = Control::findOrFail($id);

        // Obtener todos los inputs relacionados al control
        $inputs = Input::where('id_control', $control->id)->get();

        foreach ($inputs as $input) {
            // Buscar el stock del producto correspondiente
            $stock = Stock::where('id_product', $input->id_product)->first();

            if ($stock) {
                $stock->increment('stock', $input->amount);
            }
        }

        // Eliminar los inputs relacionados
        Input::where('id_control', $control->id)->delete();

        // Eliminar el control
        $control->delete();

        // Registrar el proceso de eliminación
        Process::create([
            'description' => 'Eliminó un control de insumos',
            'modulo' => 'Control',
            'codigo_modulo' => $id,
            'id_user' => Auth::id(),
            'user' => Auth::user()->name,
        ]);

        return response()->json([
            'message' => 'Registro de Insumo eliminado correctamente y stock actualizado'
        ], 200);
    }

    public function content(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $search = $request->input('search');
    
        $query = Control::with(['inputs.product.stock'])->orderBy('date', 'desc');
    
        if ($fechaInicio) {
            $query->where('date', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->where('date', '<=', $fechaFin);
        }
    
        // Meses y días de la semana en español
        $meses = [
            'enero' => '01', 'febrero' => '02', 'marzo' => '03', 'abril' => '04',
            'mayo' => '05', 'junio' => '06', 'julio' => '07', 'agosto' => '08',
            'septiembre' => '09', 'octubre' => '10', 'noviembre' => '11', 'diciembre' => '12'
        ];
        $dias = [
            'domingo' => 0, 'lunes' => 1, 'martes' => 2, 'miércoles' => 3, 'miercoles' => 3,
            'jueves' => 4, 'viernes' => 5, 'sábado' => 6, 'sabado' => 6
        ];
        $searchMes = null;
        $searchDia = null;
        $searchDiaSemana = null;
    
        if ($search) {
            $searchLower = Str::lower($search);
    
            // Buscar mes por nombre
            foreach ($meses as $nombre => $numero) {
                if (Str::contains($searchLower, $nombre)) {
                    $searchMes = $numero;
                    break;
                }
            }
    
            // Buscar día (1 o 2 dígitos)
            if (preg_match('/\b([0-2]?\d|3[01])\b/', $search, $matches)) {
                $searchDia = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            }
    
            // Buscar día de la semana por nombre
            foreach ($dias as $nombre => $numero) {
                if (Str::contains($searchLower, $nombre)) {
                    $searchDiaSemana = $numero;
                    break;
                }
            }
    
            $query->where(function($q) use ($search, $searchMes, $searchDia, $searchDiaSemana) {
                // Buscar por mes
                if ($searchMes) {
                    $q->whereRaw("MONTH(date) = ?", [$searchMes]);
                }
                // Buscar por día del mes
                if ($searchDia) {
                    $q->orWhereRaw("DAY(date) = ?", [$searchDia]);
                }
                // Buscar por día de la semana (0=domingo, 1=lunes, ...)
                if (!is_null($searchDiaSemana)) {
                    $q->orWhereRaw("WEEKDAY(date) = ?", [$searchDiaSemana == 0 ? 6 : $searchDiaSemana - 1]);
                }
                // Buscar en los inputs y productos
                $q->orWhereHas('inputs', function($q2) use ($search) {
                    $q2->where('amount', 'like', "%$search%")
                       ->orWhere('stock', 'like', "%$search%")
                       ->orWhereHas('product', function($q3) use ($search) {
                           $q3->where('name', 'like', "%$search%")
                              ->orWhere('description', 'like', "%$search%")
                              ->orWhere('code', 'like', "%$search%");
                       });
                });
            });
        }
    
        if ($perPage === 'all') {
            $controls = $query->get();
        } else {
            $controls = $query->paginate((int)$perPage);
        }
    
        $products = Product::all();
    
        return response()->json([
            'controls' => $controls,
            'products' => $products,
        ]);
    }

    // public function content(Request $request)
    // {
    //     $perPage = $request->input('per_page', 10);
    //     $fechaInicio = $request->input('fecha_inicio');
    //     $fechaFin = $request->input('fecha_fin');
    
    //     $query = Control::with('inputs.product.stock')->orderBy('date', 'desc');
    
    //     if ($fechaInicio) {
    //         $query->where('date', '>=', $fechaInicio);
    //     }
    //     if ($fechaFin) {
    //         $query->where('date', '<=', $fechaFin);
    //     }
    
    //     if ($perPage === 'all') {
    //         $controls = $query->get();
    //     } else {
    //         $controls = $query->paginate((int)$perPage);
    //     }
    
    //     $products = Product::all();
    
    //     return response()->json([
    //         'controls' => $controls,
    //         'products' => $products,
    //     ]);
    // }

    public function exportPdf(Request $request)
    {
        $query = Control::with('inputs.product');
        
        // Aplicar filtros si existen
        if ($request->has('fecha_inicio') && $request->fecha_inicio) {
            $query->where('date', '>=', $request->fecha_inicio);
        }
        
        if ($request->has('fecha_fin') && $request->fecha_fin) {
            $query->where('date', '<=', $request->fecha_fin);
        }
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('date', 'like', "%{$search}%")
                  ->orWhereHas('inputs.product', function($subQ) use ($search) {
                      $subQ->where('name', 'like', "%{$search}%")
                           ->orWhere('code', 'like', "%{$search}%");
                  });
            });
        }
        
        $controls = $query->orderBy('date', 'desc')->get();
        
        $pdf = Pdf::loadView('controls.pdf', [
            'controls' => $controls,
            'fechaInicio' => $request->fecha_inicio,
            'fechaFin' => $request->fecha_fin
        ]);
        
        return $pdf->download('control_insumos.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Control::with('inputs.product');
        
        // Aplicar filtros si existen
        if ($request->has('fecha_inicio') && $request->fecha_inicio) {
            $query->where('date', '>=', $request->fecha_inicio);
        }
        
        if ($request->has('fecha_fin') && $request->fecha_fin) {
            $query->where('date', '<=', $request->fecha_fin);
        }
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('date', 'like', "%{$search}%")
                  ->orWhereHas('inputs.product', function($subQ) use ($search) {
                      $subQ->where('name', 'like', "%{$search}%")
                           ->orWhere('code', 'like', "%{$search}%");
                  });
            });
        }
        
        $controls = $query->orderBy('date', 'desc')->get();
        
        // Crear el contenido CSV
        $csv = "Fecha,Producto,Código,Cantidad,Stock Después\n";
        
        foreach ($controls as $control) {
            foreach ($control->inputs as $input) {
                if ($input->product) {
                    $csv .= "\"{$control->date}\",";
                    $csv .= "\"{$input->product->name}\",";
                    $csv .= "\"{$input->product->code}\",";
                    $csv .= "{$input->amount},";
                    $csv .= "{$input->stock}\n";
                }
            }
        }
        
        $filename = 'control_insumos_' . date('Y-m-d') . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
