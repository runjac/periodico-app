<?php

namespace App\Http\Controllers;

use CodersFree\LaravelGreenter\Facades\Greenter;
use CodersFree\LaravelGreenter\Facades\GreenterReport;
use Illuminate\Support\Facades\Storage;
use App\Models\Customer;
use App\Models\Expense;
use Illuminate\Http\Request;

class ElectronicSalesController extends Controller
{
    // Muestra la vista
    public function index()
    {
         $customers = Customer::all();

        $expenses = Expense::where('expense_type', 'Venta manual')
            ->with([
                'receipts.customers',
                'receipts.manualSales'
            ])
            ->orderBy('date', 'desc')
            ->paginate(10);


        return view('ElectronicSales.index',[
            'customers' => $customers,
            'expenses' => $expenses,
        ]);
    }

    // Procesa y envía la factura
    public function sendInvoice(Request $request)
    {
        $data = [
            "ublVersion" => "2.1",
            "tipoOperacion" => "0101",
            "tipoDoc" => "01", // 01 = Factura
            "serie" => "F001",
            "correlativo" => "2",
            "fechaEmision" => "2025-06-12",
            "observation" => "Esta es una observación de la factura",
            "formaPago" => [
                'tipo' => 'Contado',
            ],
            "tipoMoneda" => "PEN",
            "client" => [
                "tipoDoc" => "6",
                "numDoc" => "20000000001",
                "rznSocial" => "EMPRESA X",
                "address" => [
                    "direccion" => "Av. Los Olivos 123, Lima, Lima, Lima"
                ]
            ],
            "mtoOperGravadas" => 100.00,
            "mtoIGV" => 18.00,
            "totalImpuestos" => 18.00,
            "valorVenta" => 100.00,
            "subTotal" => 118.00,
            "mtoImpVenta" => 118.00,
            "details" => [
                [
                    "codProducto" => "P001",
                    "unidad" => "NIU",
                    "cantidad" => 2,
                    "mtoValorUnitario" => 50.00,
                    "descripcion" => "PRODUCTO 1",
                    "mtoBaseIgv" => 100,
                    "porcentajeIgv" => 18.00,
                    "igv" => 18.00,
                    "tipAfeIgv" => "10",
                    "totalImpuestos" => 18.00,
                    "mtoValorVenta" => 100.00,
                    "mtoPrecioUnitario" => 59.00,
                ],
            ],
            "legends" => [
                [
                    "code" => "1000",
                    "value" => "SON CIENTO DIECIOCHO CON 00/100 SOLES",
                ],

            ],
        ];

        try {
            $response = Greenter::send('invoice', $data);

            $name = $response->getDocument()->getName();
            Storage::put("sunat/xml/{$name}.xml", $response->getXml());
            Storage::put("sunat/cdr/{$name}.zip", $response->getCdrZip());

            $pdf=GreenterReport::generatePdf($response->getDocument());
            $html = GreenterReport::generateHtml($response->getDocument());
            Storage::put("sunat/html/{$name}.html", $html);
         
            Storage::put("pdf/{$name}.pdf", $pdf);

            return response()->json([
                'success' => true,
                'cdrResponse' => $response->readCdr(),
                'xml' => Storage::url("sunat/xml/{$name}.xml"),
                'cdr' => Storage::url("sunat/cdr/{$name}.zip"),
                'pdf' => Storage::url("pdf/{$name}.pdf"),
                'html' => Storage::url("sunat/html/{$name}.html"),
                'pagina' => $html,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'code' => $e->getCode(),
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function guardarPdf(Request $request)
    {
        if ($request->hasFile('pdf')) {
            $name = $request->input('name', 'factura.pdf'); // Usa 'factura.pdf' si no se envía el nombre
            // Asegúrate de que el nombre tenga extensión .pdf
            if (pathinfo($name, PATHINFO_EXTENSION) !== 'pdf') {
                $name .= '.pdf';
            }
            $path = $request->file('pdf')->storeAs('sunat/pdf', $name);
            return response()->json([
                'success' => true,
                'path' => Storage::url($path)
            ]);
        }
        return response()->json(['success' => false], 400);
    }

}


// $data = [
//     "ublVersion" => "2.1",
//     "tipoOperacion" => "0101",
//     "tipoDoc" => "01", // 01 = Factura
//     "serie" => "F001",
//     "correlativo" => "2",
//     "fechaEmision" => "2025-06-16",
//     "formaPago" => [
//         'tipo' => 'Contado',
//     ],
//     "tipoMoneda" => "PEN",
//     "client" => [
//         "tipoDoc" => "6",
//         "numDoc" => "20000000001",
//         "rznSocial" => "EMPRESA X",
//     ],
//     // Detalles de productos/servicios
//     "details" => [
//         // Ítem exonerado
//         [
//             "codProducto" => "SERV001",
//             "unidad" => "NIU",
//             "cantidad" => 1,
//             "mtoValorUnitario" => 350.00,
//             "descripcion" => "SERVICIO EXONERADO",
//             "mtoBaseIgv" => 350.00,
//             "porcentajeIgv" => 0.00,
//             "igv" => 0.00,
//             "tipAfeIgv" => "20", // Exonerado
//             "totalImpuestos" => 0.00,
//             "mtoValorVenta" => 350.00,
//             "mtoPrecioUnitario" => 350.00,
//         ],
//         // Ítem gravado con ICBPER (bolsa plástica)
//         [
//             "codProducto" => "BOLSA01",
//             "unidad" => "NIU",
//             "cantidad" => 2,
//             "mtoValorUnitario" => 0.20,
//             "descripcion" => "BOLSA PLÁSTICA",
//             "mtoBaseIgv" => 0.40,
//             "porcentajeIgv" => 18.00,
//             "igv" => 0.07,
//             "tipAfeIgv" => "10", // Gravado
//             "totalImpuestos" => 0.07 + 1.00, // IGV + ICBPER
//             "mtoValorVenta" => 0.40,
//             "mtoPrecioUnitario" => 0.236, // con IGV
//             // Campos ICBPER:
//             "icbper" => 0.50, // Monto por bolsa (verifica tarifa SUNAT vigente)
//             "cantidadBolsas" => 2,
//             "mtoIcbper" => 1.00, // 0.50 * 2
//         ],
//     ],
//     // Totales
//     "mtoOperExoneradas" => 350.00, // Suma de exoneradas
//     "mtoOperGravadas" => 0.40,     // Suma de gravadas
//     "mtoIGV" => 0.07,              // Solo de los gravados
//     "mtoIcbper" => 1.00,           // Total ICBPER
//     "totalImpuestos" => 0.07 + 1.00, // IGV + ICBPER
//     "valorVenta" => 350.40,        // Suma de valor de venta de todos los ítems
//     "subTotal" => 350.40 + 0.07 + 1.00, // valorVenta + IGV + ICBPER
//     "mtoImpVenta" => 351.47,       // Importe total a pagar
//     // Leyendas
//     "legends" => [
//         [
//             "code" => "1000",
//             "value" => "SON TRESCIENTOS CINCUENTA Y UNO CON 47/100 SOLES",
//         ],
//     ],
// ];