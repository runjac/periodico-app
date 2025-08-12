<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;

use App\Models\PurchasedProduct;
use App\Models\Product;
use App\Models\Control;
use App\Models\Input;
use App\Models\Stock;
use App\Models\Supplier;
use App\Models\Expense;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Process;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;

class PurchasedProductController extends Controller
{
    public function index()
    {
        $products=Product::all();
        $suppliers=Supplier::all();

        // solo selecciona los registros donde la columna expense_type tenga el valor 'Productos'.
        $expenses = Expense::where('expense_type', 'Productos')
        ->with([
            'receipts.suppliers',
            'receipts.purchasedProducts'
        ])
         ->orderBy('date', 'desc')
         ->paginate(10);

        return view('PurchasedProduct.index',[
            'products'=>$products,
            'suppliers'=>$suppliers,
            'expenses'=>$expenses,
        ]);
    }

    public function store(Request $request)
    {
        ///dd($request->all());
        // Crear proveedor automáticamente si es necesario
      

        $validatedData = $request->validate([
            'date' => 'required|date',
            'receipt_type' => 'required|string',
            'number' => 'nullable|string|max:50|unique:receipts,number',
            'description' => 'nullable|string',
            'payment_type' => 'required|string',
            'id_supplier' => 'nullable|integer|exists:suppliers,id',
            'supplier_ruc' => 'nullable|string', // Nuevo campo para RUC
            'subtotal' => 'required|numeric|min:0',
            'igv' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'productos' => 'required|array|min:1',
            'productos.*.id_product' => 'required|integer|exists:products,id',
            'productos.*.quantity' => 'required|numeric|min:0.01',
            'productos.*.stock' => 'required|numeric|min:0',
            'productos.*.total_price' => 'required|numeric'
        ], [
            'date.required' => 'La fecha es obligatoria.',
            'date.date' => 'La fecha debe tener un formato válido.',
            'receipt_type.required' => 'El tipo de comprobante es obligatorio.',
            'number.string' => 'El número debe ser un texto.',
            'number.max' => 'El número no debe superar los 50 caracteres.',
            'number.unique' => 'El número de comprobante ya está registrado en otra solicitud.',
            'payment_type.required' => 'El tipo de pago es obligatorio.',
            'id_supplier.integer' => 'El proveedor debe ser un número entero.',
            'id_supplier.exists' => 'El proveedor seleccionado no es válido.',
            'subtotal.required' => 'El subtotal es obligatorio.',
            'subtotal.numeric' => 'El subtotal debe ser numérico.',
            'igv.required' => 'El IGV es obligatorio.',
            'igv.numeric' => 'El IGV debe ser numérico.',
            'total.required' => 'El total es obligatorio.',
            'total.numeric' => 'El total debe ser numérico.',
            'productos.required' => 'Debe agregar al menos un producto.',
            'productos.array' => 'El formato de productos no es válido.',
            'productos.*.id_product.required' => 'El producto es obligatorio.',
            'productos.*.id_product.integer' => 'El ID del producto debe ser un número entero.',
            'productos.*.id_product.exists' => 'El producto seleccionado no existe.',
            'productos.*.quantity.required' => 'La cantidad es obligatoria.',
            'productos.*.quantity.numeric' => 'La cantidad debe ser numérica.',
            'productos.*.quantity.min' => 'La cantidad debe ser mayor que cero.',
            'productos.*.stock.required' => 'El stock es obligatorio.',
            'productos.*.stock.numeric' => 'El stock debe ser numérico.',
            'productos.*.stock.min' => 'El stock no puede ser negativo.',
            'productos.*.total_price.required' => 'El precio total es obligatorio.',
            'productos.*.total_price.numeric' => 'El precio total debe ser numérico.',
        ]);

         $supplierId = null;

        if (!empty($validatedData['supplier_ruc'])) {
            $supplier = Supplier::where('ruc', $validatedData['supplier_ruc'])->first();

            if ($supplier) {
                $supplierId = $supplier->id;
            } else {
                try {
    $numero = $validatedData['supplier_ruc'];

    // Validar que el número existe y es numérico
    if (!$numero || !is_numeric($numero)) {
        return response()->json(['success' => false, 'message' => 'Debe enviar un número válido'], 400);
    }

    $token = env('FACTILIZA_TOKEN', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIzOTI1NyIsImh0dHA6Ly9zY2hlbWFzLm1pY3Jvc29mdC5jb20vd3MvMjAwOC8wNi9pZGVudGl0eS9jbGFpbXMvcm9sZSI6ImNvbnN1bHRvciJ9.rgBUSGl2WvQXBHXO1eYZiSBZv_NwFZTVR4D115X4FLY');

    // Determinar URL según el tipo de documento
    if (strlen($numero) === 8) {
        $url = "https://api.factiliza.com/v1/dni/info/{$numero}";
    } elseif (strlen($numero) === 11) {
        $url = "https://api.factiliza.com/v1/ruc/info/{$numero}";
    } else {
        return response()->json(['success' => false, 'message' => 'Número inválido'], 400);
    }

    // Realizar petición HTTP
    $response = Http::withHeaders([
        'Accept' => 'application/json',
        'Authorization' => 'Bearer ' . $token
    ])
    ->withoutVerifying()
    ->timeout(30)
    ->get($url);

    if (!$response->successful()) {
        return response()->json([
            'success' => false,
            'message' => 'Error al consultar la API',
            'status' => $response->status()
        ], $response->status());
    }

    $data = $response->json();

    // Procesar respuesta
    if (isset($data['success']) && $data['success'] && isset($data['data'])) {
        if (strlen($numero) === 8) {
            $dniData = $data['data'];
            $supplier = Supplier::create([
                'razon_social' => $dniData['nombre_completo'] ?? trim(($dniData['nombres'] ?? '') . ' ' . ($dniData['apellido_paterno'] ?? '') . ' ' . ($dniData['apellido_materno'] ?? '')),
                'ruc' => $dniData['numero'] ?? $numero,
                'phone' => null,
                'direccion' => $dniData['direccion_completa'] ?? $dniData['direccion'] ?? '',
                'departamento' => $dniData['departamento'] ?? '',
                'provincia' => $dniData['provincia'] ?? '',
                'distrito' => $dniData['distrito'] ?? '',
                'estado' => '',
                'condicion' => '',
            ]);
        } elseif (strlen($numero) === 11) {
            $rucData = $data['data'];
            $supplier = Supplier::create([
                'razon_social' => $rucData['nombre_o_razon_social'] ?? $rucData['razon_social'] ?? 'Sin razón social',
                'ruc' => $rucData['numero'] ?? $rucData['ruc'] ?? $numero,
                'phone' => null,
                'direccion' => $rucData['direccion_completa'] ?? $rucData['direccion'] ?? '',
                'departamento' => $rucData['departamento'] ?? '',
                'provincia' => $rucData['provincia'] ?? '',
                'distrito' => $rucData['distrito'] ?? '',
                'estado' => $rucData['estado'] ?? '',
                'condicion' => $rucData['condicion'] ?? '',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Proveedor creado exitosamente',
            'supplier_id' => $supplier->id
        ]);
    } else {
        return response()->json(['success' => false, 'message' => 'No se encontraron datos válidos.'], 404);
    }

} catch (\Illuminate\Http\Client\RequestException $e) {
    return response()->json([
        'success' => false,
        'message' => 'Error de conexión: ' . $e->getMessage()
    ], 500);
} catch (\Exception $e) {
    return response()->json([
        'success' => false,
        'message' => 'Error al procesar la solicitud: ' . $e->getMessage()
    ], 500);
}

            }
        }

        $expense=Expense::create([
            'expense_type'=>'Productos',
            'date'=>$validatedData['date'],
            'description'=>$validatedData['description'],
            'motion' => 'Egreso',
            'report' => '1',
        ]);

        $receipt=Receipt::create([
            'receipt_type'=>$validatedData['receipt_type'],
            'number'=>$validatedData['number'] ?? null,
            'payment_type'=>$validatedData['payment_type'],
            'id_supplier' => $supplierId ?? $validatedData['id_supplier'] ?? null,
            'subtotal'=>$validatedData['subtotal'],
            'total'=>$validatedData['total'],
            'igv'=>$validatedData['igv'],
            'id_expense'=>$expense->id,
        ]);


        foreach($validatedData['productos'] as $producto){

            $stock = Stock::where('id_product', $producto['id_product'])->first();

            if ($stock) {
                $stock->increment('stock', $producto['quantity']);
            } else {
                $stock = Stock::create([
                    'id_product' => $producto['id_product'],
                    'stock' => $producto['quantity']
                ]);
            }

            $purchasedProduct=PurchasedProduct::create([
                'id_product'=>$producto['id_product'],
                'quantity'=>$producto['quantity'],
                'total_price'=>$producto['total_price'],
                'id_receipt'=>$receipt->id,
                'stock' => $stock->stock,
            ]);

           
        }

        Process::create([
            'description' => 'Registro un recibo de compra de Productos',
            'modulo' => 'Compras',
            'codigo_modulo' => $expense->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json([
            'succes'=>true,
            'message'=>'Recibo de compra registrado con exito',
            'expense'=>$expense,
        ]);
        
    }

    public function show($id){
        $expense=Expense::with( 'receipts.suppliers',              
                                'receipts.purchasedProducts.product.stock')->find($id);
        return response()->json($expense);
    }

    public function destroy($id) {
        $expense = Expense::findOrFail($id);
        $receipt = Receipt::where('id_expense', $expense->id)->first();
    
        if ($receipt) {
            $purchasedProducts = PurchasedProduct::where('id_receipt', $receipt->id)->get();
    
            foreach ($purchasedProducts as $purchasedProduct) {
                $stock = Stock::where('id_product', $purchasedProduct->id_product)->first();
    
                if ($stock) {
                    $stock->decrement('stock', $purchasedProduct->quantity);
                }
            }
    
            PurchasedProduct::where('id_receipt', $receipt->id)->delete();
            Receipt::where('id_expense', $expense->id)->delete();
        }

        Process::create([
            'description' => 'Elimino una Compra',
            'modulo' => 'Compras de productos',
            'codigo_modulo' => $expense->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        $expense->delete();
    }
    
    
    public function update(Request $request, $id)
    {
        // Crear proveedor automáticamente si es necesario
        $supplierId = $request->input('id_supplier');
        if (!$supplierId && $request->input('supplier_ruc')) {
            $supplierId = $this->createSupplierFromRuc($request->input('supplier_ruc'));
        }

        $validatedData = $request->validate([
            'date' => 'required|date',
            'receipt_type' => 'required|string',
            'number' => 'nullable|string|max:50|unique:receipts,number,' . $id . ',id_expense',
            'description' => 'nullable|string',
            'payment_type' => 'required|string',
            'id_supplier' => 'nullable|integer|exists:suppliers,id',
            'supplier_ruc' => 'nullable|string',
            'subtotal' => 'required|numeric|min:0',
            'igv' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'productos' => 'required|array|min:1',
            'productos.*.id_product' => 'required|integer|exists:products,id',
            'productos.*.quantity' => 'required|numeric|min:0',
            'productos.*.stock_anterior' => 'required|numeric|min:0',
            'productos.*.stock' => 'required|numeric|min:0',
            'productos.*.total_price' => 'required|numeric|min:0'
        ], [
            'date.required' => 'La fecha es obligatoria.',
            'date.date' => 'La fecha debe tener un formato válido.',
            'receipt_type.required' => 'El tipo de comprobante es obligatorio.',
            'number.string' => 'El número debe ser un texto.',
            'number.max' => 'El número no debe superar los 50 caracteres.',
            'number.unique' => 'El número de comprobante ya está registrado en otra solicitud.',
            'payment_type.required' => 'El tipo de pago es obligatorio.',
            'id_supplier.integer' => 'El proveedor debe ser un número entero.',
            'id_supplier.exists' => 'El proveedor seleccionado no es válido.',
            'subtotal.required' => 'El subtotal es obligatorio.',
            'subtotal.numeric' => 'El subtotal debe ser numérico.',
            'igv.required' => 'El IGV es obligatorio.',
            'igv.numeric' => 'El IGV debe ser numérico.',
            'total.required' => 'El total es obligatorio.',
            'total.numeric' => 'El total debe ser numérico.',
            'productos.required' => 'Debe agregar al menos un producto.',
            'productos.array' => 'El formato de productos no es válido.',
            'productos.*.id_product.required' => 'El producto es obligatorio.',
            'productos.*.id_product.integer' => 'El ID del producto debe ser un número entero.',
            'productos.*.id_product.exists' => 'El producto seleccionado no existe.',
            'productos.*.quantity.required' => 'La cantidad es obligatoria.',
            'productos.*.quantity.numeric' => 'La cantidad debe ser numérica.',
            'productos.*.quantity.min' => 'La cantidad debe ser mayor que cero.',
            'productos.*.stock.required' => 'El stock es obligatorio.',
            'productos.*.stock.numeric' => 'El stock debe ser numérico.',
            'productos.*.stock.min' => 'El stock no puede ser negativo.',
            'productos.*.total_price.required' => 'El precio total es obligatorio.',
            'productos.*.total_price.numeric' => 'El precio total debe ser numérico.',
            'productos.*.total_price.min' => 'El precio total no puede ser negativo.'
        ]);

        $expense = Expense::findOrFail($id);
        $expense->update([
            'date' => $validatedData['date'],
            'description' => $validatedData['description'],
        ]);

        $receipt = Receipt::where('id_expense', $id)->firstOrFail();
        $receipt->update([
            'receipt_type' => $validatedData['receipt_type'],
            'number' => $validatedData['number'] ?? null,
            'date' => $validatedData['date'],
            'payment_type' => $validatedData['payment_type'],
            'id_supplier' => $supplierId ?? $validatedData['id_supplier'] ?? null,
            'subtotal' => $validatedData['subtotal'],
            'total' => $validatedData['total'],
            'igv' => $validatedData['igv'],
        ]);

        // Eliminar productos anteriores
        PurchasedProduct::where('id_receipt', $receipt->id)->delete();

        foreach ($validatedData['productos'] as $producto) {

            //comprueba si hay ceros si hay salta la siguiente fila y no inserta esa
            if ($producto['quantity'] == 0 || $producto['total_price'] == 0) {
                continue;
            }

            //para llamar al valor y si no hay insertamos un cero y tare el cero
            $stock = Stock::firstOrCreate(
                ['id_product' => $producto['id_product']],
                ['stock' => 0]
            );


            $stock->decrement('stock', $producto['stock_anterior']);
            $stock->increment('stock', $producto['quantity']);

            PurchasedProduct::create([
                'id_product' => $producto['id_product'],
                'quantity' => $producto['quantity'],
                'total_price' => $producto['total_price'],
                'id_receipt' => $receipt->id,
                'stock' => $stock->stock,
            ]);
        }

        // Registrar el proceso de actualización
        Process::create([
            'description' => 'Actualizo un recibo de compra de Productos',
            'modulo' => 'Compras',
            'codigo_modulo' => $expense->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Recibo de compra actualizado con éxito',
        ]);
    }

    public function content(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $search = $request->input('search');

        $query = Expense::where('expense_type', 'Productos')
            ->with(['receipts.suppliers', 'receipts.purchasedProducts.product'])
            ->orderBy('date', 'desc');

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
                // Buscar en recibo, proveedor, productos
                $q->orWhereHas('receipts', function($q2) use ($search) {
                    $q2->where('receipt_type', 'like', "%$search%")
                       ->orWhere('number', 'like', "%$search%")
                       ->orWhereHas('suppliers', function($q3) use ($search) {
                           $q3->where('razon_social', 'like', "%$search%");
                       })
                       ->orWhereHas('purchasedProducts.product', function($q4) use ($search) {
                           $q4->where('name', 'like', "%$search%")
                              ->orWhere('code', 'like', "%$search%");
                       });
                });
            });
        }

        if ($perPage === 'all') {
            $expenses = $query->get();
        } else {
            $expenses = $query->paginate((int)$perPage);
        }

        return response()->json([
            'expenses' => $expenses,
        ]);
    }

    public function exportPdf(Request $request)
    {
        $query = Expense::where('expense_type', 'Productos')
            ->with([
                'receipts.suppliers',
                'receipts.purchasedProducts.product'
            ])
            ->orderBy('date', 'desc');

        // Aplicar filtros
        if ($request->fecha_inicio && $request->fecha_fin) {
            $query->whereBetween('date', [$request->fecha_inicio, $request->fecha_fin]);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('receipts', function($q2) use ($search) {
                    $q2->where('receipt_type', 'like', "%$search%")
                       ->orWhere('number', 'like', "%$search%")
                       ->orWhereHas('suppliers', function($q3) use ($search) {
                           $q3->where('razon_social', 'like', "%$search%");
                       })
                       ->orWhereHas('purchasedProducts.product', function($q4) use ($search) {
                           $q4->where('name', 'like', "%$search%")
                              ->orWhere('code', 'like', "%$search%");
                       });
                });
            });
        }

        $expenses = $query->get();
        
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('PurchasedProduct.pdf', compact('expenses'));
        
        return $pdf->download('compra_productos_' . date('Y-m-d') . '.pdf');
    }

    public function exportCsv(Request $request)
    {
        $query = Expense::where('expense_type', 'Productos')
            ->with([
                'receipts.suppliers',
                'receipts.purchasedProducts.product'
            ])
            ->orderBy('date', 'desc');

        // Aplicar filtros
        if ($request->fecha_inicio && $request->fecha_fin) {
            $query->whereBetween('date', [$request->fecha_inicio, $request->fecha_fin]);
        }

        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('receipts', function($q2) use ($search) {
                    $q2->where('receipt_type', 'like', "%$search%")
                       ->orWhere('number', 'like', "%$search%")
                       ->orWhereHas('suppliers', function($q3) use ($search) {
                           $q3->where('razon_social', 'like', "%$search%");
                       })
                       ->orWhereHas('purchasedProducts.product', function($q4) use ($search) {
                           $q4->where('name', 'like', "%$search%")
                              ->orWhere('code', 'like', "%$search%");
                       });
                });
            });
        }

        $expenses = $query->get();

        $filename = 'compra_productos_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($expenses) {
            $file = fopen('php://output', 'w');
            
            // BOM para UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Encabezados
            fputcsv($file, [
                'Fecha',
                'Tipo de Recibo',
                'Número',
                'Proveedor',
                'Producto',
                'Cantidad',
                'Precio Unitario',
                'Subtotal',
                'Método de Pago',
                'Total Recibo'
            ]);

            foreach ($expenses as $expense) {
                foreach ($expense->receipts->purchasedProducts as $purchasedProduct) {
                    fputcsv($file, [
                        $expense->date,
                        $expense->receipts->receipt_type,
                        $expense->receipts->number,
                        $expense->receipts->suppliers->razon_social ?? 'Sin proveedor',
                        $purchasedProduct->product ? $purchasedProduct->product->name : '-',
                        $purchasedProduct->quantity,
                        number_format($purchasedProduct->unit_price, 2),
                        number_format($purchasedProduct->total_price, 2),
                        $expense->receipts->payment_type,
                        number_format($expense->receipts->total, 2)
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function createSupplierFromRuc($ruc)
    {
        try {
            $client = new Client();
            $token = '0f38ad836dbfa19811e709f2a13581a28b7d10e4e131dfd3824cb615e9fb6bb1';
            
            if (strlen($ruc) == 11) {
                // RUC
                $response = $client->post('https://apiperu.dev/api/ruc', [
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                    'json' => [
                        'token' => $token,
                        'ruc' => $ruc
                    ]
                ]);
            } else {
                // DNI
                $response = $client->post('https://apiperu.dev/api/dni', [
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                    'json' => [
                        'token' => $token,
                        'dni' => $ruc
                    ]
                ]);
            }

            $data = json_decode($response->getBody(), true);
            
            if ($data['success']) {
                $supplierData = $data['data'];
                
                $supplier = Supplier::create([
                    'ruc' => $ruc,
                    'razon_social' => $supplierData['nombre_o_razon_social'] ?? 
                                   $supplierData['nombres'] . ' ' . ($supplierData['apellido_paterno'] ?? '') . ' ' . ($supplierData['apellido_materno'] ?? ''),
                    'direccion' => $supplierData['direccion'] ?? $supplierData['direccion_completa'] ?? '',
                    'departamento' => $supplierData['departamento'] ?? '',
                    'provincia' => $supplierData['provincia'] ?? '',
                    'distrito' => $supplierData['distrito'] ?? '',
                    'estado' => $supplierData['estado'] ?? 'ACTIVO',
                    'condicion' => $supplierData['condicion'] ?? 'HABIDO'
                ]);

                return $supplier->id;
            }
        } catch (\Exception $e) {
            // Si no se puede consultar, crear con datos básicos
            $supplier = Supplier::create([
                'ruc' => $ruc,
                'razon_social' => 'Proveedor ' . $ruc,
                'direccion' => '',
                'departamento' => '',
                'provincia' => '',
                'distrito' => '',
                'estado' => 'ACTIVO',
                'condicion' => 'HABIDO'
            ]);

            return $supplier->id;
        }

        return null;
    }

}
