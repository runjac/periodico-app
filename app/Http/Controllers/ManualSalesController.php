<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;


use App\Models\Customer;
use App\Models\Expense;
use App\Models\CreditNote;
use App\Models\ManualSales;
use App\Models\Receipt;
use Illuminate\Http\Request;
use CodersFree\LaravelGreenter\Facades\Greenter;
use CodersFree\LaravelGreenter\Facades\GreenterReport;
use Illuminate\Support\Facades\Storage;
use App\Helpers\Util;
use Illuminate\Support\Str;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Process;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;





class ManualSalesController extends Controller
{
    public function index()
    {
        $customers = Customer::all();

        $expenses = Expense::where('expense_type', 'Venta manual')
            ->whereNotIn('id', [185, 186])
            ->with([
                'receipts.customers',
                'receipts.manualSales',
                'receipts.creditNote',
                'receipts.cuotas',
            ])
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('ManualSales.index', [
            'customers' => $customers,
            'expenses' => $expenses,
        ]);
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $validatedData = $request->validate([
            'date' => 'required|date',
            'receipt_type' => 'required|string',
            'serie' => 'nullable|string|max:10',
            'number' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'payment_type' => 'required|string',
            'payment_mode' => 'required|string|in:contado,credito',
            'customer_dni' => 'nullable|string|max:11',
            'total' => 'required|numeric|min:0',
            'direccion' => 'nullable|string',
            'productos' => 'required|array|min:1',
            'productos.*.detail' => 'required|string',
            'productos.*.amount' => 'required|numeric|min:1',
            'productos.*.unit_price' => 'required|numeric|min:0.01',
            'productos.*.total_price' => 'required|numeric|min:0.01',
            'cuotas' => 'nullable|array',
            'cuotas.*.numero_cuota' => 'required_with:cuotas|integer|min:1',
            'cuotas.*.monto' => 'required_with:cuotas|numeric|min:0.01',
            'cuotas.*.fecha_vencimiento' => 'required_with:cuotas|date|after_or_equal:today',
            'cuotas.*.estado' => 'required_with:cuotas|string|in:pendiente,pagado'
        ], [
            'date.required' => 'La fecha es obligatoria.',
            'date.date' => 'La fecha no tiene un formato válido.',

            'receipt_type.required' => 'El tipo de comprobante es obligatorio.',
            'receipt_type.string' => 'El tipo de comprobante debe ser un texto.',

            'serie.string' => 'La serie debe ser un texto.',
            'serie.max' => 'La serie no debe exceder los 10 caracteres.',

            'number.string' => 'El número de comprobante debe ser un texto.',
            'number.max' => 'El número no debe exceder los 50 caracteres.',

            'description.string' => 'La descripción debe ser un texto.',

            'payment_type.required' => 'El tipo de pago es obligatorio.',
            'payment_type.string' => 'El tipo de pago debe ser un texto.',

            'payment_mode.required' => 'El modo de pago es obligatorio.',
            'payment_mode.string' => 'El modo de pago debe ser un texto.',
            'payment_mode.in' => 'El modo de pago debe ser "contado" o "credito".',

            'customer_dni.string' => 'El DNI/RUC del cliente debe ser un texto.',
            'customer_dni.max' => 'El DNI/RUC no debe exceder los 11 caracteres.',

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

            'productos.*.unit_price.required' => 'El precio unitario del producto es obligatorio.',
            'productos.*.unit_price.numeric' => 'El precio unitario debe ser numérico.',
            'productos.*.unit_price.min' => 'El precio unitario debe ser mayor que 0.',

            'productos.*.total_price.required' => 'El precio total del producto es obligatorio.',
            'productos.*.total_price.numeric' => 'El precio total debe ser numérico.',
            'productos.*.total_price.min' => 'El precio total debe ser mayor que 0.',

            'cuotas.array' => 'El formato de cuotas no es válido.',
            'cuotas.*.numero_cuota.required_with' => 'El número de cuota es obligatorio.',
            'cuotas.*.numero_cuota.integer' => 'El número de cuota debe ser un entero.',
            'cuotas.*.numero_cuota.min' => 'El número de cuota debe ser mayor que 0.',
            'cuotas.*.monto.required_with' => 'El monto de la cuota es obligatorio.',
            'cuotas.*.monto.numeric' => 'El monto de la cuota debe ser numérico.',
            'cuotas.*.monto.min' => 'El monto de la cuota debe ser mayor que 0.',
            'cuotas.*.fecha_vencimiento.required_with' => 'La fecha de vencimiento es obligatoria.',
            'cuotas.*.fecha_vencimiento.date' => 'La fecha de vencimiento debe ser una fecha válida.',
            'cuotas.*.fecha_vencimiento.after_or_equal' => 'La fecha de vencimiento no puede ser anterior a hoy.',
            'cuotas.*.estado.required_with' => 'El estado de la cuota es obligatorio.',
            'cuotas.*.estado.in' => 'El estado debe ser "pendiente" o "pagado".',
        ]);

        // Validar cuotas si es a crédito
        if ($validatedData['payment_mode'] === 'credito') {
            if (empty($validatedData['cuotas'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Debe agregar al menos una cuota para ventas a crédito.',
                ], 422);
            }

            // Validar que el total de cuotas coincida con el total de la venta
            $totalCuotas = array_sum(array_column($validatedData['cuotas'], 'monto'));
            $totalVenta = $validatedData['total'];

            if (abs($totalCuotas - $totalVenta) > 0.01) {
                return response()->json([
                    'success' => false,
                    'message' => 'El total de las cuotas (' . number_format($totalCuotas, 2) . ') no coincide con el total de la venta (' . number_format($totalVenta, 2) . ').',
                ], 422);
            }
        }

        // Buscar o crear cliente si se proporcionó DNI/RUC
        $customerId = null;

        if (!empty($validatedData['customer_dni'])) {
            $customer = Customer::where('dni', $validatedData['customer_dni'])->first();

            if ($customer) {
                $customerId = $customer->id;
            } else {
                try {
                    $numero = $validatedData['customer_dni'];
                    $token = env('FACTILIZA_TOKEN', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIzOTI1NyIsImh0dHA6Ly9zY2hlbWFzLm1pY3Jvc29mdC5jb20vd3MvMjAwOC8wNi9pZGVudGl0eS9jbGFpbXMvcm9sZSI6ImNvbnN1bHRvciJ9.rgBUSGl2WvQXBHXO1eYZiSBZv_NwFZTVR4D115X4FLY');

                    // Determinar la URL según el tipo de documento
                    if (strlen($numero) === 8) {
                        $url = "https://api.factiliza.com/v1/dni/info/{$numero}";
                    } elseif (strlen($numero) === 11) {
                        $url = "https://api.factiliza.com/v1/ruc/info/{$numero}";
                    } else {
                        return response()->json(['success' => false, 'message' => 'Número inválido'], 400);
                    }

                    try {
                        // Realizar petición con HTTP Client de Laravel
                        $response = Http::withHeaders([
                            'Accept' => 'application/json',
                            'Authorization' => 'Bearer ' . $token
                        ])
                            ->withoutVerifying() // Solo si es necesario para SSL
                            ->timeout(30)
                            ->get($url);

                        // Verificar si la respuesta fue exitosa
                        if (!$response->successful()) {
                            return response()->json([
                                'success' => false,
                                'message' => 'No se pudo obtener datos de la API',
                                'status' => $response->status()
                            ], 400);
                        }

                        $data = $response->json();

                        // Verificar que los datos sean válidos
                        if (!isset($data['success']) || !$data['success'] || !isset($data['data'])) {
                            return response()->json([
                                'success' => false,
                                'message' => $data['message'] ?? 'No se encontraron datos válidos.'
                            ], 404);
                        }

                        $customerId = null;

                        // Procesar DNI (persona natural)
                        if (strlen($numero) === 8) {
                            $dniData = $data['data'];
                            $customer = Customer::create([
                                'name' => $dniData['nombre_completo'] ?? trim(
                                    ($dniData['nombres'] ?? '') . ' ' .
                                        ($dniData['apellido_paterno'] ?? '') . ' ' .
                                        ($dniData['apellido_materno'] ?? '')
                                ),
                                'dni' => $dniData['numero'] ?? $numero,
                                'phone' => null,
                                'direccion' => $dniData['direccion_completa'] ?? $dniData['direccion'] ?? '',
                                'departamento' => $dniData['departamento'] ?? '',
                                'provincia' => $dniData['provincia'] ?? '',
                                'distrito' => $dniData['distrito'] ?? '',
                                'estado' => '',
                                'condicion' => '',
                                'tipodocumento' => '1'
                            ]);
                            $customerId = $customer->id;
                        }
                        // Procesar RUC (empresa)
                        elseif (strlen($numero) === 11) {
                            $rucData = $data['data'];
                            $customer = Customer::create([
                                'name' => $rucData['nombre_o_razon_social'] ??
                                    $rucData['razon_social'] ??
                                    'Sin razón social',
                                'dni' => $rucData['numero'] ?? $rucData['ruc'] ?? $numero,
                                'phone' => null,
                                'direccion' => $rucData['direccion_completa'] ?? $rucData['direccion'] ?? '',
                                'departamento' => $rucData['departamento'] ?? '',
                                'provincia' => $rucData['provincia'] ?? '',
                                'distrito' => $rucData['distrito'] ?? '',
                                'estado' => $rucData['estado'] ?? '',
                                'condicion' => $rucData['condicion'] ?? '',
                                'tipodocumento' => '6'
                            ]);
                            $customerId = $customer->id;
                        }

                        // Aquí continúa con el resto de tu lógica usando $customerId

                    } catch (\Illuminate\Http\Client\RequestException $e) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Error de conexión con la API: ' . $e->getMessage()
                        ], 500);
                    } catch (\Exception $e) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Error al procesar los datos: ' . $e->getMessage()
                        ], 500);
                    }
                } catch (\Exception $e) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Error general: ' . $e->getMessage()
                    ], 500);
                }
            }
        }


        DB::beginTransaction();
        try {
            // Guardado de Expense
            $expense = Expense::create([
                'expense_type' => 'Venta manual',
                'date' => $validatedData['date'],
                'description' => $validatedData['description'] ?? null,
                'motion' => 'Ingreso',
                'report' => '1',
            ]);

            // Guardado de Receipt
            $receipt = Receipt::create([
                'receipt_type' => $validatedData['receipt_type'],
                'number' => $validatedData['number'] ?? null,
                'payment_type' => $validatedData['payment_type'],
                'payment_mode' => $validatedData['payment_mode'],
                'serie' => $validatedData['serie'] ?? null,
                'id_customer' => $customerId,
                'total' => $validatedData['total'],
                'id_expense' => $expense->id,
                'address' => $validatedData['direccion'] ?? ($customer ? $customer->direccion : null),
                'anulado' => '',
            ]);

            // Actualizar dirección del cliente
            if ($validatedData['direccion'] && $customerId) {
                $customer = Customer::find($customerId);
                $customer->direccion = $validatedData['direccion'];
                $customer->save();
            }

            // Guardar productos
            foreach ($validatedData['productos'] as $producto) {
                ManualSales::create([
                    'detail' => $producto['detail'],
                    'amount' => $producto['amount'],
                    'unit_price' => $producto['unit_price'],
                    'total_price' => $producto['total_price'],
                    'id_receipt' => $receipt->id,
                ]);
            }

            // Guardar cuotas si es venta a crédito
            if ($validatedData['payment_mode'] === 'credito' && !empty($validatedData['cuotas'])) {
                // Eliminar cuotas existentes para este recibo
                \App\Models\Cuota::where('id_receipt', $receipt->id)->delete();

                // Insertar las nuevas cuotas
                foreach ($validatedData['cuotas'] as $cuota) {
                    \App\Models\Cuota::create([
                        'numero_cuota' => 00 + $cuota['numero_cuota'],
                        'fecha_vencimiento' => $cuota['fecha_vencimiento'],
                        'monto' => $cuota['monto'],
                        'estado' => $cuota['estado'],
                        'id_receipt' => $receipt->id,
                    ]);
                }
            }

            //dd($request->all());
            // Si todo sale bien, confirmar la transacción
            DB::commit();

            // ...resto de la lógica y respuesta...
        } catch (\Throwable $e) {
            // Si ocurre un error, revertir todo lo guardado
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar la venta: ' . $e->getMessage(),
            ], 500);
        }


        $fullExpense = Expense::with([
            'receipts.customers',
            'receipts.manualSales'
        ])->find($expense->id);

        if ($fullExpense->receipts->receipt_type === 'Sin recibo') {
            return response()->json([
                'success' => true,
                'message' => 'Venta registrada con éxito.',
                'only_sale' => true, // <--- bandera
                'expense' => $expense,
            ]);
        }

        try {

            $details = [];
            foreach ($fullExpense->receipts->manualSales as $manualSale) {
                $mtoValorUnitario = $manualSale->unit_price; // Precio unitario sin IGV
                $mtoPrecioUnitario = $manualSale->unit_price; // Igual, porque no hay IGV
                $mtoBaseIgv = round($mtoValorUnitario * $manualSale->amount, 2); // Base para IGV (monto total del ítem)
                $igv = 0.00; // IGV es 0 porque es exonerado

                $details[] = [
                    "codProducto" => $manualSale->id,           // Código del producto
                    "unidad" => "ZZ",                          // Unidad de medida
                    "cantidad" => $manualSale->amount,          // Cantidad vendida
                    "mtoValorUnitario" => $mtoValorUnitario,    // Precio unitario sin IGV
                    "descripcion" => $manualSale->detail,       // Descripción del producto
                    "mtoBaseIgv" => $mtoBaseIgv,                // Base para IGV (igual al valor de venta)
                    "porcentajeIgv" => 0.00,                    // Porcentaje de IGV (0%)
                    "igv" => $igv,                              // IGV (0)
                    "tipAfeIgv" => "20",                        // Código de afectación IGV: 20 = Exonerado
                    "totalImpuestos" => $igv,                   // Total de impuestos (0)
                    "mtoValorVenta" => $mtoBaseIgv,             // Valor de venta del ítem
                    "mtoPrecioUnitario" => $mtoPrecioUnitario,  // Precio unitario (sin IGV)
                ];
            }

            // Suma los totales para los campos principales (solo exonerados)
            $mtoOperExoneradas = array_sum(array_column($details, 'mtoValorVenta')); // Total operaciones exoneradas
            $mtoIGV = 0; // IGV total (0 para exonerados)
            $totalImpuestos = $mtoIGV; // Total de impuestos (0)
            $valorVenta = $mtoOperExoneradas; // Total valor de venta (solo exonerado)
            $subTotal = $valorVenta + $totalImpuestos; // Subtotal (igual al valor de venta)
            $mtoImpVenta = $subTotal; // Importe total de la venta

            // Convertir el monto total a letras
            $mtoImpVenta = round($mtoImpVenta, 2);
            $entero = floor($mtoImpVenta);
            $decimales = sprintf("%02d", round(($mtoImpVenta - $entero) * 100));
            $letras = strtoupper($this->numeroALetras($entero));
            $valorEnLetras = "SON $letras CON $decimales/100 SOLES";

            // Configurar forma de pago y cuotas según el tipo de venta
            $formaPago = [
                "moneda" => "PEN",
                "tipo" => $fullExpense->receipts->payment_mode === 'credito' ? 'Credito' : 'Contado'
            ];

            // Si es a crédito, agregar el monto total a la forma de pago
            if ($fullExpense->receipts->payment_mode === 'credito') {
                $formaPago["monto"] = $mtoImpVenta;
            }

            // ✅ Configurar cuotas si es venta a crédito
            $cuotas = [];
            if ($fullExpense->receipts->payment_mode === 'credito') {
                // Obtener cuotas de la base de datos
                $cuotasFromDB = \App\Models\Cuota::where('id_receipt', $fullExpense->receipts->id)->get();

                foreach ($cuotasFromDB as $cuota) {
                    $cuotas[] = [
                        "moneda" => "PEN",
                        "monto" => $cuota->monto, // ✅ Monto de la cuota desde BD
                        "fechaPago" => $cuota->fecha_vencimiento . 'T00:00:00-05:00' // ✅ Fecha de vencimiento desde BD
                    ];
                }
            }

            $data = [
                "ublVersion" => "2.1",
                "tipoOperacion" => "0101",
                "tipoDoc" => $fullExpense->receipts->receipt_type === 'Factura' ? '01' : ($fullExpense->receipts->receipt_type === 'Boleta' ? '03' : $fullExpense->receipts->receipt_type),
                "serie" => $fullExpense->receipts->serie,
                "correlativo" => $fullExpense->receipts->number,
                "fechaEmision" => $fullExpense->date,

                "formaPago" => $formaPago, // ✅ Forma de pago dinámica (Contado o Crédito)
                "tipoMoneda" => "PEN",
                "client" => [
                    "tipoDoc" => $fullExpense->receipts->customers->tipodocumento ?? 0,
                    "numDoc" => $fullExpense->receipts->customers->dni,
                    "rznSocial" => $fullExpense->receipts->customers->name,
                    "address" => [
                        "direccion" => $fullExpense->receipts->customers->direccion ?? 'Sin dirección',
                        "departamento" => $fullExpense->receipts->customers->departamento ?? 'Sin departamento',
                        "provincia" => $fullExpense->receipts->customers->provincia ?? 'Sin provincia',
                        "distrito" => $fullExpense->receipts->customers->distrito ?? 'Sin distrito',
                    ]
                ],
                "mtoOperExoneradas" => $mtoOperExoneradas,
                "mtoIGV" => $mtoIGV,
                "totalImpuestos" => $totalImpuestos,
                "valorVenta" => $valorVenta,
                "subTotal" => $subTotal,
                "mtoImpVenta" => $mtoImpVenta,
                "details" => $details,
                "legends" => [
                    [
                        "code" => "1000",
                        "value" => $valorEnLetras,
                    ],
                    [
                        "code" => "1002", // ✅ Leyenda para servicios exonerados
                        "value" => "SERVICIOS EXONERADOS DEL IGV"
                    ],
                    [
                        "code" => "2002", // ✅ Leyenda para servicios prestados en la Amazonía
                        "value" => "SERVICIOS PRESTADOS EN LA AMAZONÍA PARA SER CONSUMIDOS EN LA MISMA"
                    ],

                ],
                "observacion" => $fullExpense->description

            ];

            // ✅ Agregar cuotas al array si es venta a crédito
            if ($fullExpense->receipts->payment_mode === 'credito' && !empty($cuotas)) {
                $data["cuotas"] = $cuotas;
            }

            //dd($data);

            $client = new Client();

            $response = Greenter::send('invoice', $data);

            $name = $response->getDocument()->getName();
            Storage::put("sunat/xml/{$name}.xml", $response->getXml());
            Storage::put("sunat/cdr/{$name}.zip", $response->getCdrZip());

            // Solo generar HTML con GreenterReport
            $html = GreenterReport::generateHtml($response->getDocument());
            Storage::put("sunat/html/{$name}.html", $html);

            // Solo generar PDF con DomPDF
            $pdf = PDF::loadHTML($html)->output();
            Storage::put("sunat/pdf/{$name}.pdf", $pdf);

            Expense::where('id', $expense->id)->update(['name' => $name]);
            Receipt::where('id_expense', $expense->id)->update(['respuesta' => json_encode($response->readCdr())]);


            Process::create([
                'description' => 'Envío de factura',
                'modulo' => 'Ventas',
                'codigo_modulo' => $expense->id,
                'id_user' => auth()->id(),
                'user' =>  Auth::user()->name,
            ]);

            return response()->json([
                'success' => true,
                'cdrResponse' => $response->readCdr(), // ✅ Cambiar aquí


                'message' => 'Venta registrada con éxito.',
                'expense' => $expense,
                'name' => $name,
            ]);
        } catch (\Throwable $e) {

            // Loguea el error para auditoría
            \Log::error('Error en envío a SUNAT ManualSalesController: ' . $e->getMessage(), [
            'exception' => $e
            ]);

            // Mensaje personalizado si es error de SUNAT
            $msg = $e->getMessage();
            if (
            strpos($msg, 'Error Fetching http headers') !== false ||
            strpos($msg, 'Could not connect to host') !== false ||
            strpos($msg, 'Bad Gateway') !== false ||
            strpos($msg, 'bad gateway') !== false
            ) {
            $msg = 'SUNAT está en mantenimiento, vuelva a intentar más tarde.';
            }

            // Elimina el expense si ocurre error
            $expense = Expense::findOrFail($expense->id);
            $expense->delete();

            return response()->json([
            'success' => false,
            'code' => $e->getCode(),
            'message' => $msg,
            ], 500);
        }
    }

    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);

        $expense->delete();

        process::create([
            'description' => 'Eliminación de venta manual',
            'modulo' => 'Ventas',
            'codigo_modulo' => $expense->id,
            'id_user' => auth()->id(),
            'user' => Auth::user()->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Venta eliminada con éxito.',
        ]);
    }

    public function numeroALetras($numero)
    {
        $unidades = [
            '',
            'uno',
            'dos',
            'tres',
            'cuatro',
            'cinco',
            'seis',
            'siete',
            'ocho',
            'nueve',
            'diez',
            'once',
            'doce',
            'trece',
            'catorce',
            'quince',
            'dieciséis',
            'diecisiete',
            'dieciocho',
            'diecinueve',
            'veinte'
        ];
        $decenas = [
            '',
            '',
            'veinte',
            'treinta',
            'cuarenta',
            'cincuenta',
            'sesenta',
            'setenta',
            'ochenta',
            'noventa'
        ];
        $centenas = [
            '',
            'cien',
            'doscientos',
            'trescientos',
            'cuatrocientos',
            'quinientos',
            'seiscientos',
            'setecientos',
            'ochocientos',
            'novecientos'
        ];

        if ($numero == 0) return 'cero';
        if ($numero < 0) return 'menos ' . $this->numeroALetras(abs($numero)); // ✅ Agregado $this->
        $letras = '';

        if ($numero >= 1000000) {
            $letras .= $this->numeroALetras(floor($numero / 1000000)) . ' millón'; // ✅ Agregado $this->
            if (floor($numero / 1000000) > 1) $letras .= 'es';
            $numero %= 1000000;
            if ($numero > 0) $letras .= ' ';
        }
        if ($numero >= 1000) {
            if (floor($numero / 1000) == 1) {
                $letras .= 'mil';
            } else {
                $letras .= $this->numeroALetras(floor($numero / 1000)) . ' mil'; // ✅ Agregado $this->
            }
            $numero %= 1000;
            if ($numero > 0) $letras .= ' ';
        }
        if ($numero >= 100) {
            if ($numero == 100) {
                $letras .= 'cien';
            } else {
                $letras .= $centenas[floor($numero / 100)];
            }
            $numero %= 100;
            if ($numero > 0) $letras .= ' ';
        }
        if ($numero > 20) {
            $letras .= $decenas[floor($numero / 10)];
            $numero %= 10;
            if ($numero > 0) $letras .= ' y ';
        }
        if ($numero > 0 && $numero <= 20) {
            $letras .= $unidades[$numero];
        }
        return $letras;
    }

    public function show($id)
    {
        $expense = Expense::with(['receipts.manualSales'])->findOrFail($id);
        return response()->json($expense);
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::find($id);

        $validatedData = $request->validate([
            'date' => 'required|date',
            'receipt_type' => 'required|string',
            'number' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'payment_type' => 'required|string',
            'id_customer' => 'nullable|integer|exists:customers,id', // Cambiado
            'total' => 'required|numeric|min:0',
            'productos' => 'required|array|min:1',
            'productos.*.detail' => 'required|string',
            'productos.*.amount' => 'required|numeric|min:1',
            'productos.*.unit_price' => 'required|numeric|min:0.01',
            'productos.*.total_price' => 'required|numeric|min:0.01'
        ], [
            'date.required' => 'La fecha es obligatoria.',
            'date.date' => 'La fecha no es válida.',
            'receipt_type.required' => 'El tipo de recibo es obligatorio.',
            'number.max' => 'El número no debe exceder 50 caracteres.',
            'number.unique' => 'El número de recibo ya existe.',
            'description.string' => 'La descripción debe ser texto.',
            'payment_type.required' => 'El método de pago es obligatorio.',
            'id_customer.integer' => 'El cliente seleccionado no es válido.',
            'id_customer.exists' => 'El cliente seleccionado no existe.',
            'total.required' => 'El total es obligatorio.',
            'total.numeric' => 'El total debe ser un número.',
            'total.min' => 'El total debe ser mayor o igual a 0.',
            'productos.required' => 'Debe agregar al menos un producto.',
            'productos.array' => 'El formato de productos no es válido.',
            'productos.*.detail.required' => 'El detalle es obligatorio.',
            'productos.*.amount.required' => 'La cantidad es obligatoria.',
            'productos.*.amount.numeric' => 'La cantidad debe ser un número.',
            'productos.*.amount.min' => 'La cantidad debe ser al menos 1.',
            'productos.*.unit_price.required' => 'El precio unitario es obligatorio.',
            'productos.*.unit_price.numeric' => 'El precio unitario debe ser un número.',
            'productos.*.unit_price.min' => 'El precio unitario debe ser mayor a 0.',
            'productos.*.total_price.required' => 'El precio total es obligatorio.',
            'productos.*.total_price.numeric' => 'El precio total debe ser un número.',
            'productos.*.total_price.min' => 'El precio total debe ser mayor a 0.',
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
            'id_customer' => $validatedData['id_customer'] ?? null, // Cambiado
            'total' => $validatedData['total'],
        ]);

        ManualSales::where('id_receipt', $receipt->id)->delete();

        foreach ($validatedData['productos'] as $producto) {
            ManualSales::create([
                'detail' => $producto['detail'],
                'amount' => $producto['amount'],
                'total_price' => $producto['total_price'],
                'unit_price' => $producto['unit_price'],
                'id_receipt' => $receipt->id,
            ]);
        }

        // Registrar el proceso de actualización
        Process::create([
            'description' => 'Actualización de venta manual',
            'modulo' => 'Ventas',
            'codigo_modulo' => $expense->id,
            'id_user' => auth()->id(),
            'user' => Auth::user()->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Venta actualizada con éxito.',
            'expense' => $expense,
        ]);
    }

    public function content(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $search = $request->input('search');
        $receiptType = $request->input('receipt_type'); // Nuevo filtro

        $query = Expense::where('expense_type', 'Venta manual')
            ->whereNotIn('id', [185, 186])
            ->with(['receipts.customers', 'receipts.manualSales', 'receipts.creditNote', 'receipts.cuotas'])
            ->orderBy('id', 'desc');

        if ($fechaInicio) {
            $query->where('date', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->where('date', '<=', $fechaFin);
        }

        // Filtro por tipo de comprobante
        if ($receiptType) {
            if (in_array($receiptType, ['Factura', 'Boleta', 'Sin recibo'])) {
                $query->whereHas('receipts', function ($q) use ($receiptType) {
                    $q->where('receipt_type', $receiptType);
                });
            } elseif ($receiptType === 'Boleta de credito') {
                $query->whereHas('receipts.creditNote', function ($q) {
                    $q->where('serie', 'BC01');
                });
            } elseif ($receiptType === 'Factura de credito') {
                $query->whereHas('receipts.creditNote', function ($q) {
                    $q->where('serie', 'FC01');
                });
            }
        }

        // Meses y días de la semana en español
        $meses = [
            'enero' => '01',
            'febrero' => '02',
            'marzo' => '03',
            'abril' => '04',
            'mayo' => '05',
            'junio' => '06',
            'julio' => '07',
            'agosto' => '08',
            'septiembre' => '09',
            'octubre' => '10',
            'noviembre' => '11',
            'diciembre' => '12'
        ];
        $dias = [
            'domingo' => 0,
            'lunes' => 1,
            'martes' => 2,
            'miércoles' => 3,
            'miercoles' => 3,
            'jueves' => 4,
            'viernes' => 5,
            'sábado' => 6,
            'sabado' => 6
        ];
        $searchMes = null;
        $searchDia = null;
        $searchDiaSemana = null;

        $searchSerie = null;
        $searchCorrelativo = null;

        if ($search) {
            $searchLower = Str::lower($search);

            // Buscar patrón de serie-correlativo (ej: F001-3, B001-5)
            if (preg_match('/^([a-zA-Z0-9]+)-(\d+)$/', trim($search), $matches)) {
                $searchSerie = strtoupper($matches[1]); // Convertir a mayúsculas
                $searchCorrelativo = $matches[2];
            }

            // Si la búsqueda es "anulado", filtrar por existencia de creditNote
            if ($searchLower === 'anulado') {
                $query->whereHas('receipts.creditNote');
            }
            // Si es búsqueda por serie-correlativo
            else if ($searchSerie && $searchCorrelativo) {
                $query->where(function ($q) use ($searchSerie, $searchCorrelativo) {
                    // Buscar en recibos normales (receipts)
                    $q->whereHas('receipts', function ($q2) use ($searchSerie, $searchCorrelativo) {
                        $q2->where('serie', $searchSerie)
                            ->where('number', $searchCorrelativo);
                    })
                        // También buscar en notas de crédito
                        ->orWhereHas('receipts.creditNote', function ($q3) use ($searchSerie, $searchCorrelativo) {
                            $q3->where('serie', $searchSerie)
                                ->where('correlativo', $searchCorrelativo);
                        });
                });
            } else {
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

                $query->where(function ($q) use ($search, $searchMes, $searchDia, $searchDiaSemana) {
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
                        ->orWhereHas('receipts', function ($q2) use ($search) {
                            $q2->where('receipt_type', 'like', "%$search%")
                                ->orWhere('number', 'like', "%$search%")
                                ->orWhere('serie', 'like', "%$search%")
                                ->orWhere('payment_type', 'like', "%$search%")
                                ->orWhere('subtotal', 'like', "%$search%")
                                ->orWhere('igv', 'like', "%$search%")
                                ->orWhere('total', 'like', "%$search%")
                                // Buscar por serie-correlativo concatenado en receipts
                                ->orWhereRaw("CONCAT(COALESCE(serie, ''), '-', COALESCE(number, '')) LIKE ?", ["%$search%"])
                                ->orWhereHas('customers', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%$search%")
                                        ->orWhere('dni', 'like', "%$search%");
                                })
                                ->orWhereHas('manualSales', function ($q4) use ($search) {
                                    $q4->where('detail', 'like', "%$search%");
                                });
                        })
                        // Buscar por creditNote serie-correlativo
                        ->orWhereHas('receipts.creditNote', function ($q5) use ($search) {
                            $q5->where('serie', 'like', "%$search%")
                                ->orWhere('correlativo', 'like', "%$search%")
                                ->orWhereRaw("CONCAT(serie, '-', correlativo) LIKE ?", ["%$search%"]);
                        });
                });
            }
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

    public function consultarSerie(Request $request)
    {
        $serie = $request->serie;

        // Buscar el último número usado para la serie dada (F001 o B001)
        $receipt = Receipt::where('serie', $serie)
            ->whereIn('serie', ['F001', 'B001'])
            ->orderByDesc('id')
            ->first();

        if ($receipt && is_numeric($receipt->number)) {
            $lastNumber = (int) $receipt->number;
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = '1';
        }

        return response()->json(['next_number' => $nextNumber]);
    }

    public function consultarCorrelativo(Request $request)
    {
        $serie = $request->serie;

        // Buscar el último número usado para la serie dada (FC01 o BC01)
        $creditNote = CreditNote::where('serie', $serie)
            ->whereIn('serie', ['FC01', 'BC01'])
            ->orderByDesc('correlativo')
            ->first();

        if ($creditNote && is_numeric($creditNote->correlativo)) {
            $lastNumber = (int) $creditNote->correlativo;
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return response()->json(['next_number' => $nextNumber]);
    }

    // ...existing code...

    public function anularRecibo(Request $request)
    {
        //dd($request->all());
        $expenseId = $request->input('id');
        $serieFromForm = $request->input('serie');
        $correlativoFromForm = $request->input('correlativo');


        $fullExpense = Expense::with(['receipts.customers', 'receipts.manualSales', 'receipts.creditNote'])
            ->findOrFail($expenseId);


        $serieAfectada = $fullExpense->receipts->serie ?? '';
        $numeroAfectado = $fullExpense->receipts->number ?? '';
        $numDocAfectado = $serieAfectada . '-' . $numeroAfectado;


        // Verifica si el recibo ya tiene una nota de crédito
        if ($fullExpense->receipts->creditNote) {
            return response()->json([
                'success' => false,
                'message' => 'El recibo ya tiene una nota de crédito asociada.',
            ], 400);
        }

        // Verifica si el recibo es de tipo "Sin recibo"
        if ($fullExpense->receipts->receipt_type === 'Sin recibo') {
            return response()->json([
                'success' => false,
                'message' => 'No se puede anular un recibo de tipo "Sin recibo".',
            ], 400);
        }

        $serie = $serieFromForm;
        $correlativo = (int)$correlativoFromForm;

        $existingCreditNote = CreditNote::where('serie', $serie)
            ->where('correlativo', $correlativo)
            ->first();

        if ($existingCreditNote) {
            return response()->json([
                'success' => false,
                'message' => "El correlativo {$correlativo} ya está en uso para la serie {$serie}.",
            ], 400);
        }



        DB::beginTransaction();
        try {
            $details = [];
            foreach ($fullExpense->receipts->manualSales as $manualSale) {
                $mtoValorUnitario = $manualSale->unit_price;
                $mtoPrecioUnitario = $manualSale->unit_price;
                $mtoBaseIgv = round($mtoValorUnitario * $manualSale->amount, 2);
                $igv = 0.00;
                $details[] = [
                    "codProducto" => $manualSale->id,
                    "unidad" => "ZZ",
                    "cantidad" => $manualSale->amount,
                    "mtoValorUnitario" => $mtoValorUnitario,
                    "descripcion" => $manualSale->detail,
                    "mtoBaseIgv" => $mtoBaseIgv,
                    "porcentajeIgv" => 0.00,
                    "igv" => $igv,
                    "tipAfeIgv" => "20",
                    "totalImpuestos" => $igv,
                    "mtoValorVenta" => $mtoBaseIgv,
                    "mtoPrecioUnitario" => $mtoPrecioUnitario,
                ];
            }

            $mtoOperExoneradas = array_sum(array_column($details, 'mtoValorVenta'));
            $mtoIGV = 0;
            $totalImpuestos = $mtoIGV;
            $valorVenta = $mtoOperExoneradas;
            $subTotal = $valorVenta + $totalImpuestos;
            $mtoImpVenta = $subTotal;

            $mtoImpVenta = round($mtoImpVenta, 2);
            $entero = floor($mtoImpVenta);
            $decimales = sprintf("%02d", round(($mtoImpVenta - $entero) * 100));
            $letras = strtoupper($this->numeroALetras($entero));
            $valorEnLetras = "SON $letras CON $decimales/100 SOLES";

            $formaPago = [
                "moneda" => "PEN",
                "tipo" => $fullExpense->receipts->payment_mode === 'credito' ? 'Credito' : 'Contado'
            ];

            $tipo = ($fullExpense->receipts->receipt_type === 'Factura') ? '01' : (($fullExpense->receipts->receipt_type === 'Boleta') ? '03' : $fullExpense->receipts->receipt_type);

            $data = [
                "ublVersion" => "2.1",
                "tipoDoc" => "07",
                "serie" => $serie,
                "correlativo" => $correlativo,
                "fechaEmision" => date('Y-m-d H:i:s'),
                "tipDocAfectado" => $tipo,
                "numDocfectado" => $numDocAfectado,
                "codMotivo" => "01",
                "desMotivo" => "ANULACION DE LA OPERACION",
                "tipoMoneda" => "PEN",
                "client" => [
                    "tipoDoc" => $fullExpense->receipts->customers->tipodocumento,
                    "numDoc" => $fullExpense->receipts->customers->dni,
                    "rznSocial" => $fullExpense->receipts->customers->name,
                    "address" => [
                        "direccion" => $fullExpense->receipts->customers->direccion ?? 'Sin dirección',
                        "departamento" => $fullExpense->receipts->customers->departamento ?? 'Sin departamento',
                        "provincia" => $fullExpense->receipts->customers->provincia ?? 'Sin provincia',
                        "distrito" => $fullExpense->receipts->customers->distrito ?? 'Sin distrito',
                    ]
                ],
                "mtoOperExoneradas" => $mtoOperExoneradas,
                "mtoIGV" => $mtoIGV,
                "totalImpuestos" => $totalImpuestos,
                "mtoImpVenta" => $mtoImpVenta,
                "details" => $details,
                "legends" => [
                    [
                        "code" => "1000",
                        "value" => $valorEnLetras,
                    ],
                    [
                        "code" => "1002",
                        "value" => "SERVICIOS EXONERADOS DEL IGV"
                    ],
                    [
                        "code" => "2002",
                        "value" => "SERVICIOS PRESTADOS EN LA AMAZONÍA PARA SER CONSUMIDOS EN LA MISMA"
                    ],
                ],
            ];

            $response = Greenter::send('note', $data);

            $name = $response->getDocument()->getName();
            Storage::put("sunat/xml/{$name}.xml", $response->getXml());
            Storage::put("sunat/cdr/{$name}.zip", $response->getCdrZip());

            $html = GreenterReport::generateHtml($response->getDocument());
            Storage::put("sunat/html/{$name}.html", $html);

            $pdf = PDF::loadHTML($html)->output();
            Storage::put("sunat/pdf/{$name}.pdf", $pdf);

            $fullExpense->receipts->update(['anulado' => 'Anulado']);
            $fullExpense->update(['report' => '0']);

            $expense = Expense::create([
                'expense_type' => 'Venta manual',
                'date' => now()->format('Y-m-d'),
                'description' =>  $fullExpense->description ?? 'Anulación de ' . $fullExpense->receipts->serie . '-' . $fullExpense->receipts->number,
                'motion' => 'Ingreso',
                'name' => $name,
            ]);
            $expenseId = $expense->id;

            $receiptId = Receipt::create([
                'receipt_type' => 'Nota de credito',
                'serie' => $serie,
                'number' => $correlativo,
                'id_expense' => $expenseId,
                'payment_type' => $fullExpense->receipts->payment_type,
                'id_customer' => $fullExpense->receipts->customers->id,
                'total' => $fullExpense->receipts->total,
                'respuesta' => json_encode($response->readCdr()),
            ]);

            CreditNote::create([
                'serie' => $serie,
                'correlativo' => $correlativo,
                'id_receipt' => $receiptId->id,
                'recibo_anterior' => $fullExpense->receipts->serie . '-' . $fullExpense->receipts->number,
            ]);

            Process::create([
                'description' => 'Anulo de recibo',
                'modulo' => 'Ventas',
                'codigo_modulo' => $expenseId,
                'id_user' => auth()->id(),
                'user' => Auth::user()->name,
            ]);

            foreach ($fullExpense->receipts->manualSales as $manualSale) {
                ManualSales::create([
                    'detail' => $manualSale->detail,
                    'amount' => $manualSale->amount,
                    'total_price' => $manualSale->total_price,
                    'unit_price' => $manualSale->unit_price,
                    'id_receipt' => $receiptId->id,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'cdrResponse' => $response->readCdr(),
                'message' => 'Nota de crédito registrada con éxito.',
                'name' => $name,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();

            // Loguea el error para auditoría
            \Log::error('Error en envío a SUNAT ManualSalesController: ' . $e->getMessage(), [
                'exception' => $e
            ]);

            // Mensaje personalizado si es error de SUNAT
            $msg = $e->getMessage();
            if (strpos($msg, 'Error Fetching http headers') !== false || strpos($msg, 'Could not connect to host') !== false) {
                $msg = 'SUNAT está en mantenimiento, vuelva a intentar más tarde.';
            }

            return response()->json([
                'success' => false,
                'code' => $e->getCode(),
                'message' => $msg,
            ], 500);
        }
    }


    public function exportPdf(Request $request)
    {
        $search = $request->get('search', '');
        $fechaInicio = $request->get('fecha_inicio');
        $fechaFin = $request->get('fecha_fin');

        $query = Expense::where('expense_type', 'Venta manual')
            ->with([
                'receipts.customers',
                'receipts.manualSales',
                'receipts.creditNote',
            ]);

        // Aplicar filtros de búsqueda igual que en content()
        if (!empty($search)) {
            $searchLower = \Illuminate\Support\Str::lower($search);

            if ($searchLower === 'anulado') {
                $query->whereHas('receipts.creditNote');
            } else {
                $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%$search%")
                        ->orWhere('date', 'like', "%$search%")
                        ->orWhereHas('receipts', function ($q2) use ($search) {
                            $q2->where('receipt_type', 'like', "%$search%")
                                ->orWhere('number', 'like', "%$search%")
                                ->orWhere('serie', 'like', "%$search%")
                                ->orWhere('payment_type', 'like', "%$search%")
                                ->orWhereHas('customers', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%$search%");
                                })
                                ->orWhereHas('manualSales', function ($q4) use ($search) {
                                    $q4->where('detail', 'like', "%$search%");
                                });
                        });
                });
            }
        }

        if (!empty($fechaInicio)) {
            $query->where('date', '>=', $fechaInicio);
        }

        if (!empty($fechaFin)) {
            $query->where('date', '<=', $fechaFin);
        }

        $manualSales = $query->orderBy('id', 'desc')->get();

        $pdf = Pdf::loadView('ManualSales.pdf', compact('manualSales', 'search', 'fechaInicio', 'fechaFin'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('ventas_electronicas_' . date('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Exportar ventas manuales a Excel
     */
    public function exportExcel(Request $request)
    {
        $search = $request->get('search', '');
        $fechaInicio = $request->get('fecha_inicio');
        $fechaFin = $request->get('fecha_fin');

        $query = Expense::where('expense_type', 'Venta manual')
            ->with([
                'receipts.customers',
                'receipts.manualSales',
                'receipts.creditNote',
            ]);

        // Aplicar filtros igual que en exportPdf
        if (!empty($search)) {
            $searchLower = \Illuminate\Support\Str::lower($search);

            if ($searchLower === 'anulado') {
                $query->whereHas('receipts.creditNote');
            } else {
                $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%$search%")
                        ->orWhere('date', 'like', "%$search%")
                        ->orWhereHas('receipts', function ($q2) use ($search) {
                            $q2->where('receipt_type', 'like', "%$search%")
                                ->orWhere('number', 'like', "%$search%")
                                ->orWhere('serie', 'like', "%$search%")
                                ->orWhere('payment_type', 'like', "%$search%")
                                ->orWhereHas('customers', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%$search%");
                                })
                                ->orWhereHas('manualSales', function ($q4) use ($search) {
                                    $q4->where('detail', 'like', "%$search%");
                                });
                        });
                });
            }
        }

        if (!empty($fechaInicio)) {
            $query->where('date', '>=', $fechaInicio);
        }

        if (!empty($fechaFin)) {
            $query->where('date', '<=', $fechaFin);
        }

        $manualSales = $query->orderBy('id', 'desc')->get();

        // Preparar datos para Excel
        $data = [];
        $data[] = ['Fecha', 'Tipo de Recibo', 'Serie-Número', 'Cliente', 'DNI/RUC', 'Descripción', 'Método de Pago', 'Subtotal', 'IGV', 'Total', 'Estado', 'Productos'];

        foreach ($manualSales as $sale) {
            $products = $sale->receipts->manualSales->map(function ($item) {
                return $item->detail . ' (Cant: ' . $item->amount . ', P.Unit: S/' . number_format($item->unit_price, 2) . ')';
            })->implode('; ');

            $data[] = [
                $sale->date ?? '',
                $sale->receipts->receipt_type ?? 'N/A',
                ($sale->receipts->serie ?? '') . '-' . ($sale->receipts->number ?? ''),
                $sale->receipts->customers->name ?? 'Sin cliente',
                $sale->receipts->customers->dni ?? 'N/A',
                $sale->description ?? 'N/A',
                $sale->receipts->payment_type ?? 'N/A',
                'S/ ' . number_format($sale->receipts->subtotal ?? 0, 2),
                'S/ ' . number_format($sale->receipts->igv ?? 0, 2),
                'S/ ' . number_format($sale->receipts->total ?? 0, 2),
                $sale->receipts->creditNote ? 'Anulado' : 'Activo',
                $products
            ];
        }

        // Crear el archivo Excel directamente
        $fileName = 'ventas_electronicas_' . date('Y-m-d_H-i-s') . '.xlsx';

        return response()->streamDownload(function () use ($data) {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Agregar datos
            $sheet->fromArray($data, null, 'A1');

            // Aplicar estilos a la cabecera
            $headerStyle = [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                    'color' => ['argb' => 'FFFFFFFF'],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF0d6efd'],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ];
            $sheet->getStyle('A1:L1')->applyFromArray($headerStyle);

            // Ajustar ancho de columnas
            foreach (range('A', 'L') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }

            // Aplicar bordes a toda la tabla
            $styleArray = [
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],
            ];
            $sheet->getStyle('A1:L' . count($data))->applyFromArray($styleArray);

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Exportar ventas manuales a CSV
     */
    public function exportCsv(Request $request)
    {
        $search = $request->get('search', '');
        $fechaInicio = $request->get('fecha_inicio');
        $fechaFin = $request->get('fecha_fin');

        $query = Expense::where('expense_type', 'Venta manual')
            ->with([
                'receipts.customers',
                'receipts.manualSales',
                'receipts.creditNote',
            ]);

        // Aplicar filtros igual que en exportPdf
        if (!empty($search)) {
            $searchLower = \Illuminate\Support\Str::lower($search);

            if ($searchLower === 'anulado') {
                $query->whereHas('receipts.creditNote');
            } else {
                $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%$search%")
                        ->orWhere('date', 'like', "%$search%")
                        ->orWhereHas('receipts', function ($q2) use ($search) {
                            $q2->where('receipt_type', 'like', "%$search%")
                                ->orWhere('number', 'like', "%$search%")
                                ->orWhere('serie', 'like', "%$search%")
                                ->orWhere('payment_type', 'like', "%$search%")
                                ->orWhereHas('customers', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%$search%");
                                })
                                ->orWhereHas('manualSales', function ($q4) use ($search) {
                                    $q4->where('detail', 'like', "%$search%");
                                });
                        });
                });
            }
        }

        if (!empty($fechaInicio)) {
            $query->where('date', '>=', $fechaInicio);
        }

        if (!empty($fechaFin)) {
            $query->where('date', '<=', $fechaFin);
        }

        $manualSales = $query->orderBy('id', 'desc')->get();

        // Crear el archivo CSV directamente
        $fileName = 'ventas_electronicas_' . date('Y-m-d_H-i-s') . '.csv';

        return response()->streamDownload(function () use ($manualSales) {
            $file = fopen('php://output', 'w');

            // BOM para UTF-8 (para caracteres especiales)
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Cabeceras
            fputcsv($file, [
                'Fecha',
                'Tipo de Recibo',
                'Serie-Número',
                'Cliente',
                'DNI/RUC',
                'Descripción',
                'Método de Pago',
                'Subtotal',
                'IGV',
                'Total',
                'Estado',
                'Productos'
            ]);

            // Datos
            foreach ($manualSales as $sale) {
                $products = $sale->receipts->manualSales->map(function ($item) {
                    return $item->detail . ' (Cant: ' . $item->amount . ', P.Unit: S/' . number_format($item->unit_price, 2) . ')';
                })->implode('; ');

                fputcsv($file, [
                    $sale->date ?? '',
                    $sale->receipts->receipt_type ?? 'N/A',
                    ($sale->receipts->serie ?? '') . '-' . ($sale->receipts->number ?? ''),
                    $sale->receipts->customers->name ?? 'Sin cliente',
                    $sale->receipts->customers->dni ?? 'N/A',
                    $sale->description ?? 'N/A',
                    $sale->receipts->payment_type ?? 'N/A',
                    'S/ ' . number_format($sale->receipts->subtotal ?? 0, 2),
                    'S/ ' . number_format($sale->receipts->igv ?? 0, 2),
                    'S/ ' . number_format($sale->receipts->total ?? 0, 2),
                    $sale->receipts->creditNote ? 'Anulado' : 'Activo',
                    $products
                ]);
            }

            fclose($file);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);
    }

    /**
     * Generar PDF de un recibo individual
     */
    public function generateReceiptPdf($id)
    {
        try {
            $expense = Expense::with([
                'receipts.customers',
                'receipts.manualSales',
                'receipts.creditNote',
            ])->findOrFail($id);

            // Datos para la vista PDF
            $data = [
                'expense' => $expense,
                'receipt' => $expense->receipts,
                'customer' => $expense->receipts->customers,
                'products' => $expense->receipts->manualSales,
                'company' => [
                    'name' => config('app.name', 'Mi Empresa'),
                    'ruc' => env('COMPANY_RUC', '20123456789'),
                    'address' => env('COMPANY_ADDRESS', 'Dirección de la empresa'),
                    'phone' => env('COMPANY_PHONE', '(01) 123-4567'),
                    'email' => env('COMPANY_EMAIL', 'contacto@empresa.com')
                ]
            ];

            $pdf = Pdf::loadView('ManualSales.receipt-pdf', $data);
            $pdf->setPaper('A4', 'portrait');

            $fileName = 'recibo_' . ($expense->receipts->serie ?? 'SIN') . '-' . ($expense->receipts->number ?? 'SERIE') . '_' . date('Y-m-d') . '.pdf';

            return $pdf->download($fileName);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el PDF: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar el estado de una cuota
     */
    public function updateCuotaEstado(Request $request)
    {
        dd($request->all());
        try {
            $validatedData = $request->validate([
                'cuota_id' => 'required|integer|exists:cuotas,id',
                'estado' => 'required|in:pendiente,pagado',
                'fecha_pago' => 'nullable|date'
            ]);

            $cuota = \App\Models\Cuota::findOrFail($validatedData['cuota_id']);

            // Actualizar el estado
            $cuota->estado = $validatedData['estado'];

            // Si se marca como pagado, asignar fecha de pago (si no se proporciona, usar fecha actual)
            if ($validatedData['estado'] === 'pagado') {
                $cuota->fecha_pago = $validatedData['fecha_pago'] ?? now()->format('Y-m-d');
            } else {
                // Si se marca como pendiente, quitar la fecha de pago
                $cuota->fecha_pago = null;
            }

            $cuota->save();

            // Registrar la acción en el log
            Log::info('Cuota actualizada', [
                'cuota_id' => $cuota->id,
                'nuevo_estado' => $cuota->estado,
                'fecha_pago' => $cuota->fecha_pago,
                'usuario' => Auth::user()->name ?? 'Sistema'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Cuota actualizada correctamente',
                'data' => [
                    'cuota_id' => $cuota->id,
                    'estado' => $cuota->estado,
                    'fecha_pago' => $cuota->fecha_pago
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Datos de validación incorrectos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'La cuota especificada no existe'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error al actualizar cuota', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor. Por favor, inténtalo de nuevo.'
            ], 500);
        }
    }

    /**
     * Actualizar el estado de una cuota (nuevo método para la tabla)
     */
    public function updateCuotaStatus(Request $request)
    {
        //dd($request->all());
        try {
            $validatedData = $request->validate([
                'cuota_id' => 'required|integer|exists:cuotas,id',
                'estado' => 'required|in:pendiente,pagado'
            ]);

            $cuota = \App\Models\Cuota::findOrFail($validatedData['cuota_id']);

            // Actualizar el estado
            $cuota->estado = $validatedData['estado'];

            // Si se marca como pagado, asignar fecha de pago actual
            if ($validatedData['estado'] === 'pagado') {
                $cuota->fecha_pago = now()->format('Y-m-d');
            } else {
                // Si se marca como pendiente, quitar la fecha de pago
                $cuota->fecha_pago = null;
            }

            $cuota->save();

            // Registrar la acción en el log
            Log::info('Estado de cuota actualizado desde tabla', [
                'cuota_id' => $cuota->id,
                'nuevo_estado' => $cuota->estado,
                'fecha_pago' => $cuota->fecha_pago,
                'usuario' => Auth::user()->name ?? 'Sistema'
            ]);

            return response()->json([
                'success' => true,
                'message' => "Cuota marcada como {$cuota->estado} correctamente",
                'data' => [
                    'cuota_id' => $cuota->id,
                    'estado' => $cuota->estado,
                    'fecha_pago' => $cuota->fecha_pago
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Datos de validación incorrectos',
                'errors' => $e->errors()
            ], 422);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'La cuota especificada no existe'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error al actualizar estado de cuota', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor. Por favor, inténtalo de nuevo.'
            ], 500);
        }
    }
}
