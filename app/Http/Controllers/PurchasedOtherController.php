<?php

namespace App\Http\Controllers;
use App\Models\Supplier;
use App\Models\Expense;
use App\Models\PurchasedOther;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Process;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;

class PurchasedOtherController extends Controller
{
    public function index(){
        $supplier=Supplier::all();
        

        $expenses = Expense::where('expense_type', 'Otros gastos')
        ->with([
            'receipts.suppliers',
            'receipts.purchasedOthers'
        ])
        ->orderBy('date', 'desc')
        ->paginate(10);
    

            return view('PurchasedOther.index',[
                'suppliers'=>$supplier,
                'expenses'=>$expenses,
            ]);
    }

    public function store(Request $request){

        // Crear proveedor automáticamente si es necesario
   

        //dd($request->all());
        $validatedData = $request->validate([
            'date' => 'required|date',
            'receipt_type' => 'required|string',
            'number' => 'nullable|string|max:50|unique:receipts,number',
            'description' => 'nullable|string',
            'payment_type' => 'required|string',
            'id_supplier' => 'nullable|integer|exists:suppliers,id',
            'subtotal' => 'required|numeric|min:0',
            'igv' => 'required|numeric|min:0',
            'supplier_ruc' => 'nullable|string', // Nuevo campo para RUC

            'total' => 'required|numeric|min:0',
            'productos' => 'required|array|min:1',
            'productos.*.detail' => 'required|string',
            'productos.*.amount' => 'required|numeric|min:1',
            'productos.*.total_price' => 'required|numeric|min:0.01',
            'productos.*.price_unit' => 'required|numeric|min:0.01'
        ], [
            'date.required' => 'La fecha es obligatoria.',
            'date.date' => 'La fecha no tiene un formato válido.',
            
            'receipt_type.required' => 'El tipo de comprobante es obligatorio.',
            'receipt_type.string' => 'El tipo de comprobante debe ser un texto.',

            'number.string' => 'El número de comprobante debe ser un texto.',
            'number.max' => 'El número no debe exceder los 50 caracteres.',
            'number.unique' => 'El número de comprobante ya existe.',

            'description.string' => 'La descripción debe ser un texto.',

            'payment_type.required' => 'El tipo de pago es obligatorio.',
            'payment_type.string' => 'El tipo de pago debe ser un texto.',

            'id_supplier.integer' => 'El proveedor debe ser un número entero.',
            'id_supplier.exists' => 'El proveedor seleccionado no existe.',

            'subtotal.required' => 'El subtotal es obligatorio.',
            'subtotal.numeric' => 'El subtotal debe ser un valor numérico.',
            'subtotal.min' => 'El subtotal no puede ser negativo.',

            'igv.required' => 'El IGV es obligatorio.',
            'igv.numeric' => 'El IGV debe ser un valor numérico.',
            'igv.min' => 'El IGV no puede ser negativo.',

            'total.required' => 'El total es obligatorio.',
            'total.numeric' => 'El total debe ser un valor numérico.',
            'total.min' => 'El total no puede ser negativo.',

            'productos.required' => 'Debe agregar al menos un producto.',
            'productos.array' => 'El formato de productos no es válido.',
            'productos.min' => 'Debe registrar al menos un producto.',

            'productos.*.detail.required' => 'El detalle es obligatorio.',
            'productos.*.detail.string' => 'El identificador del detalle debe ser un texto.',

            'productos.*.amount.required' => 'La cantidad del producto es obligatoria.',
            'productos.*.amount.numeric' => 'La cantidad debe ser un número.',
            'productos.*.amount.min' => 'La cantidad debe ser al menos 1.',

            'productos.*.total_price.required' => 'El precio total del producto es obligatorio.',
            'productos.*.total_price.numeric' => 'El precio total debe ser numérico.',
            'productos.*.total_price.min' => 'El precio total debe ser mayor que 0.',
            'productos.*.price_unit.required' => 'El precio unitario del producto es obligatorio.',
            'productos.*.price_unit.numeric' => 'El precio unitario debe ser numérico.',
            'productos.*.price_unit.min' => 'El precio unitario debe ser mayor que 0.',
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
            'expense_type'=>'Otros gastos',
            'date'=>$validatedData['date'],
            'description'=>$validatedData['description'] ?? null,
            'motion' => 'Egreso',
            'report' => '1',
        ]);
        

        $receipt=Receipt::create([
            'receipt_type'=>$validatedData['receipt_type'],
            'number'=>$validatedData['number'] ?? null,
            'payment_type'=>$validatedData['payment_type'],
            'id_supplier' => $supplierId ?? $validatedData['id_supplier'] ?? null,
            'subtotal'=>$validatedData['subtotal'],
            'igv'=>$validatedData['igv'],
            'total'=>$validatedData['total'],
            'id_expense'=>$expense->id,
        ]);
     
        foreach($validatedData['productos'] as $producto){

            $purchasedother=PurchasedOther::create([
                'detail' => $producto['detail'],
                'amount'=>$producto['amount'],
                'total_price'=>$producto['total_price'],
                'price_unit'=>$producto['price_unit'],
                'id_receipt'=>$receipt->id,
            ]);

        }

        Process::create([
            'description' => 'Registro una Compra',
            'modulo' => 'Otros Compras',
            'codigo_modulo' => $expense->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json([
            'success'=>true,
            'message'=>'Gasto registrado con exito.',
            'expense'=>$expense,
            
        ]);
    }

    public function destroy($id){

        $expense=Expense::findOrFail($id);
        $expense->delete();

        Process::create([
            'description' => 'Elimino una Compra',
            'modulo' => 'Otra Compra',
            'codigo_modulo' => $expense->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json([
            'success'=>true,
            'message'=>'Gasto eliminado con exito.',
        ]);
    }

    public function show($id){
        $expense = Expense::with(['receipts.purchasedOthers', 'receipts.suppliers'])->findOrFail($id);
        return response()->json($expense);
    }

    public function update(Request $request, $id){

        // Crear proveedor automáticamente si es necesario
        $supplierId = $request->input('id_supplier');
        if (!$supplierId && $request->input('supplier_ruc')) {
            $supplierId = $this->createSupplierFromRuc($request->input('supplier_ruc'));
        }

        //dd($request->all());
        $expense = Expense::find($id);

        $validatedData = $request->validate([
            'date' => 'required|date',
            'receipt_type' => 'required|string',
            'number' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'payment_type' => 'required|string',
            'id_supplier' => 'nullable|integer|exists:suppliers,id',
            'subtotal' => 'required|numeric|min:0',
            'igv' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'productos' => 'required|array|min:1',
            'productos.*.detail' => 'required|string',
            'productos.*.amount' => 'required|numeric|min:1',
            'productos.*.total_price' => 'required|numeric|min:0.01',
            'productos.*.price_unit' => 'required|numeric|min:0.01',
        ], [
            'date.required' => 'La fecha es obligatoria.',
            'date.date' => 'La fecha no es válida.',
            'receipt_type.required' => 'El tipo de recibo es obligatorio.',
            'number.max' => 'El número no debe exceder 50 caracteres.',
            'number.unique' => 'El número de recibo ya existe.',
            'description.string' => 'La descripción debe ser texto.',
            'payment_type.required' => 'El método de pago es obligatorio.',
            'id_supplier.integer' => 'El proveedor seleccionado no es válido.',
            'id_supplier.exists' => 'El proveedor seleccionado no existe.',
            'subtotal.required' => 'El subtotal es obligatorio.',
            'subtotal.numeric' => 'El subtotal debe ser un número.',
            'subtotal.min' => 'El subtotal debe ser mayor o igual a 0.',
            'igv.required' => 'El IGV es obligatorio.',
            'igv.numeric' => 'El IGV debe ser un número.',
            'igv.min' => 'El IGV debe ser mayor o igual a 0.',
            'total.required' => 'El total es obligatorio.',
            'total.numeric' => 'El total debe ser un número.',
            'total.min' => 'El total debe ser mayor o igual a 0.',
            'productos.required' => 'Debe agregar al menos un producto.',
            'productos.array' => 'El formato de productos no es válido.',
            'productos.*.detail.required' => 'El detalle es obligatorio.',
            'productos.*.amount.required' => 'La cantidad es obligatoria.',
            'productos.*.amount.numeric' => 'La cantidad debe ser un número.',
            'productos.*.amount.min' => 'La cantidad debe ser al menos 1.',
            'productos.*.total_price.required' => 'El precio total es obligatorio.',
            'productos.*.total_price.numeric' => 'El precio total debe ser un número.',
            'productos.*.total_price.min' => 'El precio total debe ser mayor a 0.',
            'productos.*.price_unit.required' => 'El precio unitario es obligatorio.',
            'productos.*.price_unit.numeric' => 'El precio unitario debe ser un número.',
            'productos.*.price_unit.min' => 'El precio unitario debe ser mayor a 0.',
        ]);


        $expense->update([
            'date' => $validatedData['date'],
            'description' => $validatedData['description']
        ]);

        $receipt = Receipt::where('id_expense', $id)->firstOrFail();

        $receipt->update([
            'receipt_type' => $validatedData['receipt_type'],
            'number' => $validatedData['number'] ?? null,
            'payment_type' => $validatedData['payment_type'],
            'id_supplier' => $supplierId ?? $validatedData['id_supplier'] ?? null,
            'subtotal' => $validatedData['subtotal'],
            'igv' => $validatedData['igv'],
            'total' => $validatedData['total'],
        ]);

        // Eliminar productos existentes
        PurchasedOther::where('id_receipt', $receipt->id)->delete();

        // Agregar nuevos productos
        foreach ($validatedData['productos'] as $producto) {
            PurchasedOther::create([
                'detail' => $producto['detail'],
                'amount' => $producto['amount'],
                'total_price' => $producto['total_price'],
                'price_unit' => $producto['price_unit'],
                'id_receipt' => $receipt->id,
            ]);
        }

        Process::create([
            'description' => 'Actualizo un gasto',
            'modulo' => 'Otra Compra',
            'codigo_modulo' => $expense->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Gasto actualizado con éxito.',
            'expense' => $expense,
        ]);
    }

    public function content(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $search = $request->input('search');

        $query = Expense::where('expense_type', 'Otros gastos')
            ->with(['receipts.suppliers', 'receipts.purchasedOthers'])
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

            foreach ($meses as $nombre => $numero) {
                if (Str::contains($searchLower, $nombre)) {
                    $searchMes = $numero;
                    break;
                }
            }

            if (preg_match('/\b([0-2]?\d|3[01])\b/', $search, $matches)) {
                $searchDia = str_pad($matches[1], 2, '0', STR_PAD_LEFT);
            }

            foreach ($dias as $nombre => $numero) {
                if (Str::contains($searchLower, $nombre)) {
                    $searchDiaSemana = $numero;
                    break;
                }
            }

            $query->where(function($q) use ($search, $searchMes, $searchDia, $searchDiaSemana) {
                if ($searchMes) {
                    $q->whereRaw("MONTH(date) = ?", [$searchMes]);
                }
                if ($searchDia) {
                    $q->orWhereRaw("DAY(date) = ?", [$searchDia]);
                }
                if (!is_null($searchDiaSemana)) {
                    $q->orWhereRaw("WEEKDAY(date) = ?", [$searchDiaSemana == 0 ? 6 : $searchDiaSemana - 1]);
                }
                $q->orWhere('description', 'like', "%$search%")
                  ->orWhere('date', 'like', "%$search%")
                  ->orWhereHas('receipts', function($q2) use ($search) {
                      $q2->where('receipt_type', 'like', "%$search%")
                         ->orWhere('number', 'like', "%$search%")
                         ->orWhere('payment_type', 'like', "%$search%")
                         ->orWhere('subtotal', 'like', "%$search%")
                         ->orWhere('igv', 'like', "%$search%")
                         ->orWhere('total', 'like', "%$search%")
                         ->orWhereHas('suppliers', function($q3) use ($search) {
                             $q3->where('razon_social', 'like', "%$search%");
                         })
                         ->orWhereHas('purchasedOthers', function($q4) use ($search) {
                             $q4->where('detail', 'like', "%$search%");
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
        $query = Expense::where('expense_type', 'Otros gastos')
            ->with([
                'receipts.suppliers',
                'receipts.purchasedOthers'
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
                       ->orWhereHas('purchasedOthers', function($q4) use ($search) {
                           $q4->where('detail', 'like', "%$search%");
                       });
                });
            });
        }

        $expenses = $query->get();
        
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('PurchasedOther.pdf', compact('expenses'));
        
        return $pdf->download('otros_gastos_' . date('Y-m-d') . '.pdf');
    }

    public function exportCsv(Request $request)
    {
        $query = Expense::where('expense_type', 'Otros gastos')
            ->with([
                'receipts.suppliers',
                'receipts.purchasedOthers'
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
                       ->orWhereHas('purchasedOthers', function($q4) use ($search) {
                           $q4->where('detail', 'like', "%$search%");
                       });
                });
            });
        }

        $expenses = $query->get();

        $filename = 'otros_gastos_' . date('Y-m-d') . '.csv';
        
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
                'Detalle',
                'Cantidad',
                'Precio Unitario',
                'Subtotal',
                'Método de Pago',
                'Total Recibo'
            ]);

            foreach ($expenses as $expense) {
                foreach ($expense->receipts->purchasedOthers as $purchasedOther) {
                    fputcsv($file, [
                        $expense->date,
                        $expense->receipts->receipt_type,
                        $expense->receipts->number,
                        $expense->receipts->suppliers->razon_social ?? 'Sin proveedor',
                        $purchasedOther->detail,
                        $purchasedOther->amount,
                        number_format($purchasedOther->price_unit, 2),
                        number_format($purchasedOther->total_price, 2),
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