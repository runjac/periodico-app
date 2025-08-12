<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class GeneralController extends Controller
{
   
    public function ReportGeneral()
    {
        $today = now()->toDateString(); // Obtiene la fecha actual en formato 'Y-m-d'
        $query = Expense::with(['receipts.suppliers', 'receipts.customers', 'receipts.creditNote'])
            ->orderBy('date', 'desc')
            ->where('report', '1')
            ->whereDoesntHave('receipts.creditNote');

        $expenses = $query->paginate(10);

        return view('Reports.general', [
            'expenses' => $expenses,
        ]);
    }

     
    public function show($id)
    {
        $expense = Expense::with([
            'receipts.purchasedOthers',
            'receipts.purchasedProducts.product',
            'receipts.manualSales'
        ])->findOrFail($id);
    
        return response()->json($expense);
    }


    public function content(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $search = $request->input('search');
        $motion = $request->input('motion');
        $receipt_type = $request->input('receipt_type');
        $payment_type = $request->input('payment_type');
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');
        $today = now()->toDateString();

        $query = Expense::with(['receipts.suppliers', 'receipts.customers', 'receipts.creditNote'])
            ->orderBy('date', 'desc')
             ->where('report', '1')
            ->whereDoesntHave('receipts.creditNote'); // Excluir si tiene creditNote

        if ($fechaInicio) {
            $query->where('date', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->where('date', '<=', $fechaFin);
        }

        // Filtro por tipo (Ingreso/Egreso)
        if ($motion && in_array($motion, ['Ingreso', 'Egreso'])) {
            $query->where('motion', $motion);
        }

        // Filtro por tipo de recibo
        if ($receipt_type) {
            $query->whereHas('receipts', function($q) use ($receipt_type) {
                $q->where('receipt_type', 'like', "%$receipt_type%");
            });
        }

        // Filtro por tipo de pago
        if ($payment_type) {
            $query->whereHas('receipts', function($q) use ($payment_type) {
                $q->where('payment_type', 'like', "%$payment_type%");
            });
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

        // Filtro por búsqueda general en campos de expenses y receipts
        if ($search) {
            $searchLower = Str::lower($search);

            foreach ($meses as $nombre => $numero) {
                if (\Illuminate\Support\Str::contains($searchLower, $nombre)) {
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
                    // WEEKDAY: 0 = lunes, 6 = domingo. Ajuste para español (0=domingo)
                    $q->orWhereRaw("WEEKDAY(date) = ?", [$searchDiaSemana == 0 ? 6 : $searchDiaSemana - 1]);
                }
                $q->where('description', 'like', "%$search%")
                  ->orWhere('date', 'like', "%$search%")
                  ->orWhere('motion', 'like', "%$search%")
                  ->orWhereHas('receipts', function($q2) use ($search) {
                      $q2->where('receipt_type', 'like', "%$search%")
                         ->orWhere('number', 'like', "%$search%")
                         ->orWhere('payment_type', 'like', "%$search%")
                         ->orWhere('total', 'like', "%$search%")
                         // Buscar por nombre de cliente
                         ->orWhereHas('customers', function($q3) use ($search) {
                             $q3->where('name', 'like', "%$search%");
                         })
                         // Buscar por razón social de proveedor
                         ->orWhereHas('suppliers', function($q4) use ($search) {
                             $q4->where('razon_social', 'like', "%$search%");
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

    /**
     * Exportar reporte general a PDF
     */
    public function exportPdf(Request $request)
    {
        $query = Expense::with(['receipts.suppliers', 'receipts.customers', 'receipts.creditNote'])
            ->orderBy('date', 'desc')
             ->where('report', '1')
            ->whereDoesntHave('receipts.creditNote');

        // Aplicar los mismos filtros que en content()
        $motion = $request->input('motion');
        $receipt_type = $request->input('receipt_type');
        $payment_type = $request->input('payment_type');
        $search = $request->input('search');
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        if ($fechaInicio) {
            $query->where('date', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->where('date', '<=', $fechaFin);
        }

        if ($motion && in_array($motion, ['Ingreso', 'Egreso'])) {
            $query->where('motion', $motion);
        }

        if ($receipt_type) {
            $query->whereHas('receipts', function($q) use ($receipt_type) {
                $q->where('receipt_type', 'like', "%$receipt_type%");
            });
        }

        if ($payment_type) {
            $query->whereHas('receipts', function($q) use ($payment_type) {
                $q->where('payment_type', 'like', "%$payment_type%");
            });
        }

        // Aplicar filtro de búsqueda (mismo código que en content())
        if ($search) {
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

            $searchLower = Str::lower($search);

            foreach ($meses as $nombre => $numero) {
                if (\Illuminate\Support\Str::contains($searchLower, $nombre)) {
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
                $q->where('description', 'like', "%$search%")
                  ->orWhere('date', 'like', "%$search%")
                  ->orWhere('motion', 'like', "%$search%")
                  ->orWhereHas('receipts', function($q2) use ($search) {
                      $q2->where('receipt_type', 'like', "%$search%")
                         ->orWhere('number', 'like', "%$search%")
                         ->orWhere('payment_type', 'like', "%$search%")
                         ->orWhere('total', 'like', "%$search%")
                         ->orWhereHas('customers', function($q3) use ($search) {
                             $q3->where('name', 'like', "%$search%");
                         })
                         ->orWhereHas('suppliers', function($q4) use ($search) {
                             $q4->where('razon_social', 'like', "%$search%");
                         });
                  });
            });
        }

        $expenses = $query->get();

        // Calcular totales para las estadísticas
        $totalIngreso = $expenses->where('motion', 'Ingreso')->sum(fn($e) => $e->receipts->total ?? 0);
        $totalEgreso = $expenses->where('motion', 'Egreso')->sum(fn($e) => $e->receipts->total ?? 0);

        // Datos para métodos de pago
        $paymentMethods = [];
        foreach ($expenses as $expense) {
            $paymentType = $expense->receipts->payment_type ?? 'Sin especificar';
            $total = $expense->receipts->total ?? 0;
            if (!isset($paymentMethods[$paymentType])) {
                $paymentMethods[$paymentType] = ['ingresos' => 0, 'egresos' => 0];
            }
            if ($expense->motion === 'Ingreso') {
                $paymentMethods[$paymentType]['ingresos'] += $total;
            } elseif ($expense->motion === 'Egreso') {
                $paymentMethods[$paymentType]['egresos'] += $total;
            }
        }

        // Datos para tipos de recibo
        $receiptTypes = [];
        foreach ($expenses as $expense) {
            $receiptType = $expense->receipts->receipt_type ?? 'Sin especificar';
            $total = $expense->receipts->total ?? 0;
            if (!isset($receiptTypes[$receiptType])) {
                $receiptTypes[$receiptType] = ['ingresos' => 0, 'egresos' => 0];
            }
            if ($expense->motion === 'Ingreso') {
                $receiptTypes[$receiptType]['ingresos'] += $total;
            } elseif ($expense->motion === 'Egreso') {
                $receiptTypes[$receiptType]['egresos'] += $total;
            }
        }

        $data = [
            'expenses' => $expenses,
            'totalIngreso' => $totalIngreso,
            'totalEgreso' => $totalEgreso,
            'paymentMethods' => $paymentMethods,
            'receiptTypes' => $receiptTypes,
            'filters' => [
                'motion' => $motion,
                'receipt_type' => $receipt_type,
                'payment_type' => $payment_type,
                'search' => $search,
                'fecha_inicio' => $fechaInicio,
                'fecha_fin' => $fechaFin
            ]
        ];

        $pdf = Pdf::loadView('Reports.general-pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        
        $filename = 'reporte_general';
        if ($fechaInicio && $fechaFin) {
            $filename .= '_' . $fechaInicio . '_' . $fechaFin;
        } elseif ($fechaInicio) {
            $filename .= '_desde_' . $fechaInicio;
        } elseif ($fechaFin) {
            $filename .= '_hasta_' . $fechaFin;
        }
        $filename .= '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Exportar reporte general a Excel/CSV
     */
    public function exportExcel(Request $request)
    {
        $query = Expense::with(['receipts.suppliers', 'receipts.customers', 'receipts.creditNote'])
            ->orderBy('date', 'desc')
             ->where('report', '1')
            ->whereDoesntHave('receipts.creditNote');

        // Aplicar los mismos filtros que en content()
        $motion = $request->input('motion');
        $receipt_type = $request->input('receipt_type');
        $payment_type = $request->input('payment_type');
        $search = $request->input('search');
        $fechaInicio = $request->input('fecha_inicio');
        $fechaFin = $request->input('fecha_fin');

        if ($fechaInicio) {
            $query->where('date', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $query->where('date', '<=', $fechaFin);
        }

        if ($motion && in_array($motion, ['Ingreso', 'Egreso'])) {
            $query->where('motion', $motion);
        }

        if ($receipt_type) {
            $query->whereHas('receipts', function($q) use ($receipt_type) {
                $q->where('receipt_type', 'like', "%$receipt_type%");
            });
        }

        if ($payment_type) {
            $query->whereHas('receipts', function($q) use ($payment_type) {
                $q->where('payment_type', 'like', "%$payment_type%");
            });
        }

        // Aplicar filtro de búsqueda (mismo código que en content())
        if ($search) {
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

            $searchLower = Str::lower($search);

            foreach ($meses as $nombre => $numero) {
                if (\Illuminate\Support\Str::contains($searchLower, $nombre)) {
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
                $q->where('description', 'like', "%$search%")
                  ->orWhere('date', 'like', "%$search%")
                  ->orWhere('motion', 'like', "%$search%")
                  ->orWhereHas('receipts', function($q2) use ($search) {
                      $q2->where('receipt_type', 'like', "%$search%")
                         ->orWhere('number', 'like', "%$search%")
                         ->orWhere('payment_type', 'like', "%$search%")
                         ->orWhere('total', 'like', "%$search%")
                         ->orWhereHas('customers', function($q3) use ($search) {
                             $q3->where('name', 'like', "%$search%");
                         })
                         ->orWhereHas('suppliers', function($q4) use ($search) {
                             $q4->where('razon_social', 'like', "%$search%");
                         });
                  });
            });
        }

        $expenses = $query->get();

        // Crear el contenido CSV
        $csv = "Tipo,Recibo,Cliente,Proveedor,Concepto,Egreso,Ingreso,Método de Pago,Fecha\n";
        foreach ($expenses as $expense) {
            $csv .= "\"" . str_replace('"', '""', $expense->motion) . "\",";
            $csv .= "\"" . str_replace('"', '""', $expense->receipts->receipt_type ?? '') . " #" . ($expense->receipts->number ?? '') . "\",";
            $csv .= "\"" . str_replace('"', '""', $expense->receipts->customers->name ?? '-') . "\",";
            $csv .= "\"" . str_replace('"', '""', $expense->receipts->suppliers->razon_social ?? '-') . "\",";
            $csv .= "\"" . str_replace('"', '""', $expense->description ?? '') . "\",";
            
            // Egreso e Ingreso
            if ($expense->motion === 'Egreso') {
                $csv .= "\"" . ($expense->receipts->total ?? '0') . "\",";
                $csv .= "\"\",";
            } elseif ($expense->motion === 'Ingreso') {
                $csv .= "\"\",";
                $csv .= "\"" . ($expense->receipts->total ?? '0') . "\",";
            } else {
                $csv .= "\"\",\"\",";
            }
            
            $csv .= "\"" . str_replace('"', '""', $expense->receipts->payment_type ?? '') . "\",";
            $csv .= "\"" . $expense->date . "\"\n";
        }

        $filename = 'reporte_general';
        if ($fechaInicio && $fechaFin) {
            $filename .= '_' . $fechaInicio . '_' . $fechaFin;
        } elseif ($fechaInicio) {
            $filename .= '_desde_' . $fechaInicio;
        } elseif ($fechaFin) {
            $filename .= '_hasta_' . $fechaFin;
        }
        $filename .= '.csv';

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Transfer-Encoding', 'binary');
    }    
}
