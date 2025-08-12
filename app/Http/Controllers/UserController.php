<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Process;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    public function index(){
        $users=User::all();
        return view('users.index',[
            'users'=>$users,
        ]);
    }

    public function destroy($id){
        $user = user::findOrFail($id);

        // Eliminar la imagen del usero
        if ($user->photo && file_exists(public_path('images/usuarios/' . $user->photo))) {
            unlink(public_path('images/usuarios/' . $user->photo));
        }
        $user->delete();

        // Registrar el proceso de eliminación
        Process::create([
            'description' => 'Elimino un usuario',
            'modulo' => 'Usuarios',
            'codigo_modulo' => $user->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json(['message' => 'usuario eliminado correctamente'], 200);
    }

    public function show($id)
    {
        $users = user::findOrFail($id);
        return response()->json($users);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:users,name',
            'email' => 'nullable|email|max:255|unique:users,email',
            'rol' => 'required|string|max:255',
            'password' => 'required|string|min:6',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048',
        ], [
            'name.required' => 'El nombre del usuario es obligatorio.',
            'name.unique' => 'Este nombre ya está registrado.',
            'email.email' => 'Debe ingresar un correo válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'rol.required' => 'El rol del usuario es obligatorio.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'photo.required' => 'La foto es obligatoria.',
            'photo.image' => 'El archivo debe ser una imagen.',
            'photo.mimes' => 'La imagen debe ser jpeg, png, jpg o gif.',
            'photo.max' => 'El tamaño máximo de la imagen es 5MB.',
        ]);

        $imageName = time() . '.' . $request->photo->extension();
        $request->photo->move(public_path('images/usuarios'), $imageName);

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'rol' => $validatedData['rol'],
            'password' => bcrypt($validatedData['password']),
            'photo' => $imageName,
        ]);

        // Registrar el proceso de creación
        Process::create([
            'description' => 'Registro un usuario',
            'modulo' => 'Usuarios',
            'codigo_modulo' => $user->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json([
            'message' => 'Usuario registrado con éxito.',
            'user' => $user,
        ], 201);
    }


    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:users,name,' . $id,
            'email' => 'nullable|email|max:255|unique:users,email,' . $id,
            'rol' => 'required|string|max:255',
            'password' => 'nullable|string|min:6',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048',
        ], [
            'name.required' => 'El nombre del usuario es obligatorio.',
            'name.unique' => 'Este nombre ya está registrado.',
            'email.email' => 'Debe ingresar un correo válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'rol.required' => 'El rol del usuario es obligatorio.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'photo.image' => 'El archivo debe ser una imagen.',
            'photo.mimes' => 'La imagen debe ser jpeg, png, jpg o gif.',
            'photo.max' => 'El tamaño máximo de la imagen es 5MB.',
        ]);

        // Verifica si la contraseña es proporcionada, si es así, la encripta
        if ($request->filled('password')) {
            $password = bcrypt($validatedData['password']);
        } else {
            $password = $user->password;  // Mantiene la contraseña actual si no se proporciona una nueva
        }


        // Verifica si hay una nueva foto
        if ($request->hasFile('photo')) {
            // Elimina la foto anterior si existe
            if ($user->photo && file_exists(public_path('images/usuarios/'.$user->photo))) {
                unlink(public_path('images/usuarios/'.$user->photo));
            }

            // Guarda la nueva foto
            $imageName = time() . '.' . $request->photo->extension();
            $request->photo->move(public_path('images/usuarios'), $imageName);
            $user->photo = $imageName;
        }

        $user->update([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'] ?? null,
            'rol' => $validatedData['rol'],
            'password' => $password, 
        ]);

        // Registrar el proceso de actualización
        Process::create([
            'description' => 'Actualizo un usuario',
            'modulo' => 'Usuarios',
            'codigo_modulo' => $user->id,
            'id_user' => auth()->id(),
            'user' => auth()->user()->name,
        ]);

        return response()->json([
            'message' => 'Usuario actualizado con éxito.',
            'user' => $user,
        ], 200);
    }

    public function exportPdf(Request $request)
    {
        $query = User::query();
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('rol', 'like', "%{$search}%");
            });
        }
        
        // Excluir el usuario actual (igual que en la vista)
        $query->where('id', '!=', Auth::id());
        
        $users = $query->get();
        $pdf = Pdf::loadView('users.pdf', ['users' => $users]);
        return $pdf->download('lista_usuarios.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = User::query();
        
        // Aplicar filtros si existen
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('rol', 'like', "%{$search}%");
            });
        }
        
        // Excluir el usuario actual (igual que en la vista)
        $query->where('id', '!=', Auth::id());
        
        $users = $query->get();
        
        // Crear el contenido CSV
        $csv = "ID,Nombre,Email,Rol\n";
        foreach ($users as $user) {
            $csv .= "{$user->id},";
            $csv .= "\"{$user->name}\",";
            $csv .= "\"{$user->email}\",";
            $csv .= "\"{$user->rol}\"\n";
        }
        
        $filename = 'usuarios_' . date('Y-m-d') . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }




}
