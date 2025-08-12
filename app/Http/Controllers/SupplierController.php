<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;

use App\Models\Supplier;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use App\Models\Process;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;


class SupplierController extends Controller
{
    public function index(){
        $suppliers = Supplier::orderBy('id', 'desc')->get();
        return view('suppliers.index',[
            'suppliers'=>$suppliers,
        ]);
    }

    public function consultarRUC(Request $request)
    {
        $numero = $request->ruc;
        
        // Validar que el número existe y es numérico
        if (!$numero || !is_numeric($numero)) {
            return response()->json(['error' => 'Debe enviar un número válido'], 400);
        }

        $token = env('FACTILIZA_TOKEN', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIzOTI1NyIsImh0dHA6Ly9zY2hlbWFzLm1pY3Jvc29mdC5jb20vd3MvMjAwOC8wNi9pZGVudGl0eS9jbGFpbXMvcm9sZSI6ImNvbnN1bHRvciJ9.rgBUSGl2WvQXBHXO1eYZiSBZv_NwFZTVR4D115X4FLY');

        // Determinar la URL según el tipo de documento
        if (strlen($numero) === 8) {
            $url = "https://api.factiliza.com/v1/dni/info/{$numero}";
        } elseif (strlen($numero) === 11) {
            $url = "https://api.factiliza.com/v1/ruc/info/{$numero}";
        } else {
            return response()->json(['error' => 'Número inválido'], 400);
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
                    'error' => 'Error al consultar la API',
                    'status' => $response->status()
                ], $response->status());
            }

            $data = $response->json();

            // Procesar respuesta según el tipo de documento
            if (strlen($numero) === 8 && isset($data['success']) && $data['success'] && isset($data['data'])) {
                return response()->json(['dniData' => $data['data']]);
            } elseif (strlen($numero) === 11 && isset($data['success']) && $data['success'] && isset($data['data'])) {
                return response()->json(['rucData' => $data['data']]);
            } else {
                return response()->json([
                    'error' => $data['message'] ?? 'No se encontró información'
                ], 404);
            }

        } catch (\Illuminate\Http\Client\RequestException $e) {
            return response()->json([
                'error' => 'Error de conexión: ' . $e->getMessage()
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al procesar la solicitud: ' . $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        // Validación de los datos recibidos
        $validatedData = $request->validate([
            'ruc' => 'nullable|string|max:11|unique:suppliers,ruc',
            'razon_social' => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:255',
            'provincia' => 'nullable|string|max:255',
            'distrito' => 'nullable|string|max:255',
            'estado' => 'nullable|string|max:50',
            'condicion' => 'nullable|string|max:50',
        ], [
            'razon_social.required' => 'La razón social es obligatoria.',
            'razon_social.string' => 'La razón social debe ser una cadena de texto.',
            'razon_social.max' => 'La razón social no puede tener más de 255 caracteres.',
            'ruc.string' => 'El RUC debe ser una cadena de texto.',
            'ruc.max' => 'El RUC no puede tener más de 11 caracteres.',
            'ruc.unique' => 'El RUC ya está registrado.',
            'direccion.string' => 'La dirección debe ser una cadena de texto.',
            'direccion.max' => 'La dirección no puede tener más de 255 caracteres.',
            'departamento.string' => 'El departamento debe ser una cadena de texto.',
            'departamento.max' => 'El departamento no puede tener más de 255 caracteres.',
            'provincia.string' => 'La provincia debe ser una cadena de texto.',
            'provincia.max' => 'La provincia no puede tener más de 255 caracteres.',
            'distrito.string' => 'El distrito debe ser una cadena de texto.',
            'distrito.max' => 'El distrito no puede tener más de 255 caracteres.',
            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'condicion.string' => 'La condición debe ser una cadena de texto.',
            'condicion.max' => 'La condición no puede tener más de 50 caracteres.', 
            // Puedes agregar otros mensajes personalizados si lo deseas
        ]);


        $supplier = Supplier::create($validatedData);
        $suppliers = Supplier::orderBy('razon_social')->get();
        // Responder con un mensaje de éxito

        // Registrar el proceso de creación
        Process::create([
            'description' => 'Registro un proveedor',
            'modulo' => 'Proveedores',
            'codigo_modulo' => $supplier->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json([
            'message' => 'Proveedor registrado con éxito',
           'proveedor' => $supplier,
            'suppliers' => $suppliers,
        ], 201);
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);

        if ($supplier->receipts()->exists()) {
                return response()->json([
                    'message' => 'No se puede eliminar el proveedor porque tiene comprobantes asociados.'
                ], 400);
        }
        
        $supplier->delete();

        // Registrar el proceso de eliminación
        Process::create([
            'description' => 'Elimino un proveedor',
            'modulo' => 'Proveedores',
            'codigo_modulo' => $supplier->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json(['message' => 'Proveedor eliminado correctamente'], 200);
    }

    public function show($id)
    {
        $supplier = Supplier::find($id);

        // Verificamos si el proveedor existe
        if (!$supplier) {
            return response()->json(['message' => 'Proveedor no encontrado.'], 404);
        }

        return response()->json($supplier);  // Devuelves los datos del proveedor
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::find($id);

        // Verificamos si el proveedor existe
        if (!$supplier) {
            return response()->json(['message' => 'Proveedor no encontrado.'], 404);
        }

        // Validación de los datos enviados
        $validatedData = $request->validate([
            'ruc' => 'required|string|max:11',
            'razon_social' => 'required|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'departamento' => 'nullable|string|max:100',
            'provincia' => 'nullable|string|max:100',
            'distrito' => 'nullable|string|max:100',
            'estado' => 'nullable|string|max:50',
            'condicion' => 'nullable|string|max:50',
        ],[
            'ruc.required' => 'El campo RUC es obligatorio.',
            'ruc.string' => 'El RUC debe ser una cadena de texto.',
            'ruc.max' => 'El RUC no puede tener más de 11 caracteres.',
            'ruc.unique' => 'El RUC ya está registrado.',
            'razon_social.required' => 'El campo Razón Social es obligatorio.',
            'razon_social.string' => 'La Razón Social debe ser una cadena de texto.',
            'razon_social.max' => 'La Razón Social no puede tener más de 255 caracteres.',
            'direccion.string' => 'La dirección debe ser una cadena de texto.',
            'direccion.max' => 'La dirección no puede tener más de 255 caracteres.',
            'departamento.string' => 'El departamento debe ser una cadena de texto.',
            'departamento.max' => 'El departamento no puede tener más de 100 caracteres.',
            'provincia.string' => 'La provincia debe ser una cadena de texto.',
            'provincia.max' => 'La provincia no puede tener más de 100 caracteres.',
            'distrito.string' => 'El distrito debe ser una cadena de texto.',
            'distrito.max' => 'El distrito no puede tener más de 100 caracteres.',
            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'condicion.string' => 'La condición debe ser una cadena de texto.',
            'condicion.max' => 'La condición no puede tener más de 50 caracteres.'
        ]);

        // Actualizamos los datos del proveedor
        $supplier->update($validatedData);

        // Registrar el proceso de actualización
        Process::create([
            'description' => 'Actualizo un proveedor',  
            'modulo' => 'Proveedores',
            'codigo_modulo' => $supplier->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json(['message' => 'Proveedor actualizado exitosamente.'], 200);
    }

    public function exportPdf(Request $request)
    {
        $query = Supplier::orderBy('id', 'desc');
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ruc', 'like', "%{$search}%")
                  ->orWhere('razon_social', 'like', "%{$search}%")
                  ->orWhere('direccion', 'like', "%{$search}%")
                  ->orWhere('departamento', 'like', "%{$search}%")
                  ->orWhere('provincia', 'like', "%{$search}%")
                  ->orWhere('distrito', 'like', "%{$search}%");
            });
        }
        
        $suppliers = $query->get();
        $pdf = Pdf::loadView('suppliers.pdf', ['suppliers' => $suppliers]);
        return $pdf->download('lista_proveedores.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Supplier::orderBy('id', 'desc');
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ruc', 'like', "%{$search}%")
                  ->orWhere('razon_social', 'like', "%{$search}%")
                  ->orWhere('direccion', 'like', "%{$search}%")
                  ->orWhere('departamento', 'like', "%{$search}%")
                  ->orWhere('provincia', 'like', "%{$search}%")
                  ->orWhere('distrito', 'like', "%{$search}%");
            });
        }
        
        $suppliers = $query->get();
        
        // Crear el contenido CSV
        $csv = "ID,RUC/DNI,Razón Social,Dirección,Estado,Condición,Departamento,Provincia,Distrito\n";
        foreach ($suppliers as $supplier) {
            $csv .= "{$supplier->id},";
            $csv .= "\"{$supplier->ruc}\",";
            $csv .= "\"{$supplier->razon_social}\",";
            $csv .= "\"{$supplier->direccion}\",";
            $csv .= "\"{$supplier->estado}\",";
            $csv .= "\"{$supplier->condicion}\",";
            $csv .= "\"{$supplier->departamento}\",";
            $csv .= "\"{$supplier->provincia}\",";
            $csv .= "\"{$supplier->distrito}\"\n";
        }
        
        $filename = 'proveedores_' . date('Y-m-d') . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Buscar proveedor por RUC/DNI
     */
    public function searchByRuc(Request $request)
    {
        $ruc = $request->input('ruc');
        
        if (!$ruc) {
            return response()->json([
                'success' => false,
                'message' => 'RUC/DNI es requerido.'
            ], 400);
        }

        // Buscar en la base de datos local primero
        $supplier = Supplier::where('ruc', $ruc)->first();
        
        if ($supplier) {
            // Proveedor encontrado en BD
            return response()->json([
                'success' => true,
                'supplier' => [
                    'id' => $supplier->id,
                    'razon_social' => $supplier->razon_social,
                    'ruc' => $supplier->ruc,
                    'direccion' => $supplier->direccion,
                    'departamento' => $supplier->departamento,
                    'provincia' => $supplier->provincia,
                    'distrito' => $supplier->distrito,
                    'estado' => $supplier->estado,
                    'condicion' => $supplier->condicion
                ],
                'source' => 'database'
            ]);
        }

        // Si no existe en BD, buscar en API externa
        try {
            $token = '0f38ad836dbfa19811e709f2a13581a28b7d10e4e131dfd3824cb615e9fb6bb1';
            $client = new Client(['base_uri' => 'https://apiperu.dev', 'verify' => false]);
            
            if (strlen($ruc) > 8) {
                // Buscar por RUC
                $response = $client->request('POST', '/api/ruc', [
                    'http_errors' => false,
                    'connect_timeout' => 5,
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ],
                    'json' => ['ruc' => $ruc],
                ]);
                
                $data = json_decode($response->getBody()->getContents(), true);
                
                if (isset($data['success']) && $data['success'] && isset($data['data'])) {
                    $rucData = $data['data'];
                    return response()->json([
                        'success' => false,
                        'external_data' => [
                            'razon_social' => $rucData['nombre_o_razon_social'] ?? $rucData['razon_social'] ?? 'Sin nombre',
                            'ruc' => $rucData['ruc'] ?? $ruc,
                            'direccion' => $rucData['direccion'] ?? '',
                            'departamento' => $rucData['departamento'] ?? '',
                            'provincia' => $rucData['provincia'] ?? '',
                            'distrito' => $rucData['distrito'] ?? '',
                            'estado' => $rucData['estado'] ?? '',
                            'condicion' => $rucData['condicion'] ?? ''
                        ],
                        'source' => 'external_api'
                    ]);
                }
            } elseif (strlen($ruc) === 8) {
                // Buscar por DNI - para personas naturales
                $response = $client->request('POST', '/api/dni', [
                    'http_errors' => false,
                    'connect_timeout' => 5,
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ],
                    'json' => ['dni' => $ruc],
                ]);
                
                $data = json_decode($response->getBody()->getContents(), true);
                
                if (isset($data['success']) && $data['success'] && isset($data['data'])) {
                    $dniData = $data['data'];
                    return response()->json([
                        'success' => false,
                        'external_data' => [
                            'razon_social' => trim(($dniData['nombres'] ?? '') . ' ' . ($dniData['apellido_paterno'] ?? '') . ' ' . ($dniData['apellido_materno'] ?? '')),
                            'ruc' => $dniData['numero'] ?? $ruc,
                            'direccion' => '',
                            'departamento' => '',
                            'provincia' => '',
                            'distrito' => '',
                            'estado' => '',
                            'condicion' => ''
                        ],
                        'source' => 'external_api'
                    ]);
                }
            }
        } catch (\Exception $e) {
            // Error en API externa
            return response()->json([
                'success' => false,
                'message' => 'Error al consultar API externa: ' . $e->getMessage()
            ], 500);
        }

        // No encontrado en ningún lado
        return response()->json([
            'success' => false,
            'message' => 'Proveedor no encontrado.'
        ], 404);
    }

}
