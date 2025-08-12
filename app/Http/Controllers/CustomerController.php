<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;

use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Models\Process;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('id', 'desc')->get();
        $suppliers=Supplier::all();
        return view('Customers.index', [
            'customers' => $customers,
            'suppliers' => $suppliers,
        ]);
    }


  public function consultarDNI(Request $request)
{
    $numero = $request->input('dni');

    if (!$numero || !is_numeric($numero)) {
        return response()->json(['error' => 'Debe enviar un número válido'], 400);
    }

    $token = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIzOTI1NyIsImh0dHA6Ly9zY2hlbWFzLm1pY3Jvc29mdC5jb20vd3MvMjAwOC8wNi9pZGVudGl0eS9jbGFpbXMvcm9sZSI6ImNvbnN1bHRvciJ9.rgBUSGl2WvQXBHXO1eYZiSBZv_NwFZTVR4D115X4FLY';

    // Determinar la URL según el tipo de documento
    if (strlen($numero) === 8) {
        $url = "https://api.factiliza.com/v1/dni/info/{$numero}";
    } elseif (strlen($numero) === 11) {
        $url = "https://api.factiliza.com/v1/ruc/info/{$numero}";
    } else {
        return response()->json(['error' => 'Número inválido'], 400);
    }

    try {
        // Usar HTTP Client de Laravel (más seguro y moderno)
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $token
        ])
        ->withoutVerifying() // Solo si es necesario para SSL
        ->timeout(30) // Timeout de 30 segundos
        ->get($url);

        // Verificar si la respuesta fue exitosa
        if (!$response->successful()) {
            return response()->json([
                'error' => 'Error al consultar la API',
                'status' => $response->status()
            ], $response->status());
        }

        $data = $response->json();

        if (strlen($numero) === 8 && isset($data['success']) && $data['success'] && isset($data['data'])) {
            $dniData = $data['data'];
            return response()->json([
                'dniData' => [
                    'nombres' => $dniData['nombres'] ?? '',
                    'apellidoPaterno' => $dniData['apellido_paterno'] ?? '',
                    'apellidoMaterno' => $dniData['apellido_materno'] ?? '',
                    'document_number' => $dniData['numero'] ?? $numero,
                    'nombre_completo' => $dniData['nombre_completo'] ?? '',
                    'departamento' => $dniData['departamento'] ?? '',
                    'provincia' => $dniData['provincia'] ?? '',
                    'distrito' => $dniData['distrito'] ?? '',
                    'direccion' => $dniData['direccion'] ?? '',
                    'direccion_completa' => $dniData['direccion_completa'] ?? '',
                    'ubigeo_reniec' => $dniData['ubigeo_reniec'] ?? '',
                    'ubigeo_sunat' => $dniData['ubigeo_sunat'] ?? '',
                ]
            ]);
        } elseif (strlen($numero) === 11 && isset($data['success']) && $data['success'] && isset($data['data'])) {
            $rucData = $data['data'];
            return response()->json([
                'rucData' => [
                    'razonSocial' => $rucData['nombre_o_razon_social'] ?? $rucData['razon_social'] ?? '',
                    'numero_documento' => $rucData['numero'] ?? $rucData['ruc'] ?? $numero,
                    'tipo_contribuyente' => $rucData['tipo_contribuyente'] ?? '',
                    'estado' => $rucData['estado'] ?? '',
                    'condicion' => $rucData['condicion'] ?? '',
                    'departamento' => $rucData['departamento'] ?? '',
                    'provincia' => $rucData['provincia'] ?? '',
                    'distrito' => $rucData['distrito'] ?? '',
                    'direccion' => $rucData['direccion'] ?? '',
                    'direccion_completa' => $rucData['direccion_completa'] ?? '',
                    'ubigeo_sunat' => $rucData['ubigeo_sunat'] ?? '',
                ]
            ]);
        } else {
            return response()->json([
                'error' => $data['message'] ?? 'No se encontró información'
            ], 404);
        }

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Error de conexión: ' . $e->getMessage()
        ], 500);
    }
}


   public function consultarRucAnexo(Request $request)
{
    $ruc = $request->input('dni');
    
    if (!$ruc || !is_numeric($ruc) || strlen($ruc) != 11) {
        return response()->json(['success' => false, 'error' => 'RUC inválido'], 400);
    }

    $token = env('FACTILIZA_TOKEN', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIzOTI1NyIsImh0dHA6Ly9zY2hlbWFzLm1pY3Jvc29mdC5jb20vd3MvMjAwOC8wNi9pZGVudGl0eS9jbGFpbXMvcm9sZSI6ImNvbnN1bHRvciJ9.rgBUSGl2WvQXBHXO1eYZiSBZv_NwFZTVR4D115X4FLY');

    try {
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $token
        ])
        ->withoutVerifying() // Solo si es necesario para SSL
        ->timeout(30)
        ->get("https://api.factiliza.com/v1/ruc/anexo/{$ruc}");

        if (!$response->successful()) {
            return response()->json([
                'success' => false, 
                'error' => 'Error al consultar la API',
                'status' => $response->status()
            ], $response->status());
        }

        $data = $response->json();
        
        // Devuelve la respuesta tal como viene de la API
        return response()->json($data);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'error' => 'Error de conexión: ' . $e->getMessage()
        ], 500);
    }
}

public function consultarDomicilioFiscalRuc(Request $request)
{
    $ruc = $request->input('dni');
    
    if (!$ruc || !is_numeric($ruc) || strlen($ruc) != 11) {
        return response()->json(['success' => false, 'error' => 'RUC inválido'], 400);
    }

    $token = env('FACTILIZA_TOKEN', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIzOTI1NyIsImh0dHA6Ly9zY2hlbWFzLm1pY3Jvc29mdC5jb20vd3MvMjAwOC8wNi9pZGVudGl0eS9jbGFpbXMvcm9sZSI6ImNvbnN1bHRvciJ9.rgBUSGl2WvQXBHXO1eYZiSBZv_NwFZTVR4D115X4FLY');

    try {
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $token
        ])
        ->withoutVerifying() // Solo si es necesario para SSL
        ->timeout(30)
        ->get("https://api.factiliza.com/v1/ruc/info/{$ruc}");

        if (!$response->successful()) {
            return response()->json([
                'success' => false, 
                'error' => 'Error al consultar la API',
                'status' => $response->status()
            ], $response->status());
        }

        $data = $response->json();

        // Si la respuesta es exitosa y tiene data
        if (isset($data['success']) && $data['success'] && isset($data['data'])) {
            // Si data es array, devolverlo tal como está
            if (is_array($data['data'])) {
                return response()->json(['success' => true, 'data' => $data['data']]);
            } else {
                // Si data no es array, convertirlo en array
                return response()->json(['success' => true, 'data' => [$data['data']]]);
            }
        } else {
            return response()->json([
                'success' => false, 
                'message' => $data['message'] ?? 'No se encontraron registros', 
                'source' => 'api.factiliza.com'
            ]);
        }

    } catch (\Exception $e) {
        return response()->json([
            'success' => false, 
            'error' => 'Error de conexión: ' . $e->getMessage()
        ], 500);
    }
}

public function store(Request $request)
{
    $validatedData = $request->validate([
            'dni' => 'nullable|string|unique:customers,dni',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'estado' => 'nullable|string|max:50',
            'condicion' => 'nullable|string|max:50',
            'departamento' => 'nullable|string|max:100',
            'provincia' => 'nullable|string|max:100',
            'distrito' => 'nullable|string|max:100',
            'tipodocumento' => 'nullable|string|max:20',
        ], [
            'dni.string' => 'El DNI debe ser una cadena de texto.',
            'dni.unique' => 'El DNI ya está registrado.',
            'name.required' => 'El nombre es obligatorio.',
            'name.string' => 'El Nombre debe ser una cadena de texto.',
            'name.max' => 'El Nombre no puede tener más de 255 caracteres.',
            'phone.string' => 'El teléfono debe ser una cadena de texto.',
            'phone.max' => 'El teléfono no puede tener más de 20 caracteres.',
            'direccion.string' => 'La dirección debe ser una cadena de texto.',
            'direccion.max' => 'La dirección no puede tener más de 255 caracteres.',
            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'condicion.string' => 'La condición debe ser una cadena de texto.',
            'condicion.max' => 'La condición no puede tener más de 50 caracteres.',
            'departamento.string' => 'El departamento debe ser una cadena de texto.',
            'departamento.max' => 'El departamento no puede tener más de 100 caracteres.',
            'provincia.string' => 'La provincia debe ser una cadena de texto.',
            'provincia.max' => 'La provincia no puede tener más de 100 caracteres.',
            'distrito.string' => 'El distrito debe ser una cadena de texto.',
            'distrito.max' => 'El distrito no puede tener más de 100 caracteres.',
            'tipodocumento.string' => 'El tipo de documento debe ser una cadena de texto.',
            'tipodocumento.max' => 'El tipo de documento no puede tener más de 20 caracteres.',
        ]);

        $customer = Customer::create($validatedData);
        $customers = Customer::orderBy('name')->get();

        // Registrar el proceso de creación
        Process::create([
            'description' => 'Registro de cliente',
            'modulo' => 'Cliente',
            'codigo_modulo' => $customer->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);
        return response()->json([
            'message' => 'Cliente registrado con éxito',
            'cliente' => $customer,
            'customers' => $customers,
        ], 201);
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);

        if ($customer->receipts()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar el cliente porque tiene comprobantes asociados.'
            ], 400);
        }

        // Registrar el proceso de eliminación
        Process::create([
            'description' => 'Eliminación de cliente',
            'modulo' => 'Cliente',
            'codigo_modulo' => $customer->id,
            'id_user' => auth()->id(),      
            'user' =>  Auth::user()->name,
        ]);
        
        $customer->delete();

        return response()->json(['message' => 'Cliente eliminado correctamente'], 200);
    }

    public function show($id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json(['message' => 'Cliente no encontrado.'], 404);
        }

        return response()->json($customer);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::find($id);

        if (!$customer) {
            return response()->json(['message' => 'Cliente no encontrado.'], 404);
        }

        $validatedData = $request->validate([
            'dni' => 'nullable|string|unique:customers,dni,' . $customer->id,
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'estado' => 'nullable|string|max:50',
            'condicion' => 'nullable|string|max:50',
            'departamento' => 'nullable|string|max:100',
            'provincia' => 'nullable|string|max:100',
            'distrito' => 'nullable|string|max:100',
            'tipodocumento' => 'nullable|string|max:20',
        ], [
            'dni.string' => 'El DNI debe ser una cadena de texto.',
            'dni.unique' => 'El DNI ya está registrado.',
            'name.required' => 'El nombre es obligatorio.',
            'name.string' => 'El Nombre debe ser una cadena de texto.',
            'name.max' => 'El Nombre no puede tener más de 255 caracteres.',
            'phone.string' => 'El teléfono debe ser una cadena de texto.',
            'phone.max' => 'El teléfono no puede tener más de 20 caracteres.',
            'direccion.string' => 'La dirección debe ser una cadena de texto.',
            'direccion.max' => 'La dirección no puede tener más de 255 caracteres.',
            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.max' => 'El estado no puede tener más de 50 caracteres.',
            'condicion.string' => 'La condición debe ser una cadena de texto.',
            'condicion.max' => 'La condición no puede tener más de 50 caracteres.',
            'departamento.string' => 'El departamento debe ser una cadena de texto.',
            'departamento.max' => 'El departamento no puede tener más de 100 caracteres.',
            'provincia.string' => 'La provincia debe ser una cadena de texto.',
            'provincia.max' => 'La provincia no puede tener más de 100 caracteres.',
            'distrito.string' => 'El distrito debe ser una cadena de texto.',
            'distrito.max' => 'El distrito no puede tener más de 100 caracteres.',
            'tipodocumento.string' => 'El tipo de documento debe ser una cadena de texto.',
            'tipodocumento.max' => 'El tipo de documento no puede tener más de 20 caracteres.',
        ]);

        $customer->update($validatedData);

        // Registrar el proceso de actualización
        Process::create([
            'description' => 'Actualización de cliente',
            'modulo' => 'Cliente',
            'codigo_modulo' => $customer->id,
            'id_user' => auth()->id(),
            'user' =>  Auth::user()->name,
        ]);

        return response()->json(['message' => 'Cliente actualizado exitosamente.'], 200);
    }

    public function exportPdf(Request $request)
    {
        $query = Customer::orderBy('id', 'desc');
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('dni', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('direccion', 'like', "%{$search}%")
                  ->orWhere('departamento', 'like', "%{$search}%");
            });
        }
        
        $customers = $query->get();
        $pdf = Pdf::loadView('Customers.pdf', ['customers' => $customers]);
        return $pdf->download('lista_clientes.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Customer::orderBy('id', 'desc');
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('dni', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('direccion', 'like', "%{$search}%")
                  ->orWhere('departamento', 'like', "%{$search}%");
            });
        }
        
        $customers = $query->get();
        
        // Crear el contenido CSV
        $csv = "ID,DNI/RUC,Nombre,Teléfono,Dirección,Departamento,Provincia,Distrito\n";
        foreach ($customers as $customer) {
            $csv .= "{$customer->id},";
            $csv .= "\"{$customer->dni}\",";
            $csv .= "\"{$customer->name}\",";
            $csv .= "\"{$customer->phone}\",";
            $csv .= "\"{$customer->direccion}\",";
            $csv .= "\"{$customer->departamento}\",";
            $csv .= "\"{$customer->provincia}\",";
            $csv .= "\"{$customer->distrito}\"\n";
        }
        
        $filename = 'clientes_' . date('Y-m-d') . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Buscar cliente por DNI/RUC
     */
    public function searchByDni(Request $request)
    {
        $dni = $request->input('dni');
        
        if (!$dni) {
            return response()->json([
                'success' => false,
                'message' => 'DNI/RUC es requerido.'
            ], 400);
        }

        // Buscar en la base de datos local primero
        $customer = Customer::where('dni', $dni)->first();
        
        if ($customer) {
            // Cliente encontrado en BD
            return response()->json([
                'success' => true,
                'customer' => [
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'dni' => $customer->dni,
                    'phone' => $customer->phone,
                    'direccion' => $customer->direccion,
                    'tipodocumento' => $customer->tipodocumento
                ],
                'source' => 'database'
            ]);
        }

        // Si no existe en BD, buscar en API externa
        try {
            $token = '0f38ad836dbfa19811e709f2a13581a28b7d10e4e131dfd3824cb615e9fb6bb1';
            $client = new Client(['base_uri' => 'https://apiperu.dev', 'verify' => false]);
            
            if (strlen($dni) > 8) {
                // Buscar por RUC
                $response = $client->request('POST', '/api/ruc', [
                    'http_errors' => false,
                    'connect_timeout' => 5,
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ],
                    'json' => ['ruc' => $dni],
                ]);
                
                $data = json_decode($response->getBody()->getContents(), true);
                
                if (isset($data['success']) && $data['success'] && isset($data['data'])) {
                    $rucData = $data['data'];
                    return response()->json([
                        'success' => false,
                        'external_data' => [
                            'name' => $rucData['nombre_o_razon_social'] ?? $rucData['razon_social'] ?? 'Sin nombre',
                            'dni' => $rucData['ruc'] ?? $dni,
                            'direccion' => $rucData['direccion'] ?? '',
                            'departamento' => $rucData['departamento'] ?? '',
                            'provincia' => $rucData['provincia'] ?? '',
                            'distrito' => $rucData['distrito'] ?? '',
                            'estado' => $rucData['estado'] ?? '',
                            'condicion' => $rucData['condicion'] ?? '',
                            'tipodocumento' => '6' // RUC
                        ],
                        'source' => 'external_api'
                    ]);
                }
            } elseif (strlen($dni) === 8) {
                // Buscar por DNI
                $response = $client->request('POST', '/api/dni', [
                    'http_errors' => false,
                    'connect_timeout' => 5,
                    'headers' => [
                        'Authorization' => 'Bearer ' . $token,
                        'Content-Type' => 'application/json',
                        'Accept' => 'application/json',
                    ],
                    'json' => ['dni' => $dni],
                ]);
                
                $data = json_decode($response->getBody()->getContents(), true);
                
                if (isset($data['success']) && $data['success'] && isset($data['data'])) {
                    $dniData = $data['data'];
                    return response()->json([
                        'success' => false,
                        'external_data' => [
                            'name' => trim(($dniData['nombres'] ?? '') . ' ' . ($dniData['apellido_paterno'] ?? '') . ' ' . ($dniData['apellido_materno'] ?? '')),
                            'dni' => $dniData['numero'] ?? $dni,
                            'direccion' => '',
                            'departamento' => '',
                            'provincia' => '',
                            'distrito' => '',
                            'estado' => '',
                            'condicion' => '',
                            'tipodocumento' => '1' // DNI
                        ],
                        'source' => 'external_api'
                    ]);
                }
            }

            // No encontrado en API externa
            return response()->json([
                'success' => false,
                'message' => 'DNI/RUC no encontrado en SUNAT.'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al consultar el servicio externo: ' . $e->getMessage()
            ], 500);
        }
    }
}
