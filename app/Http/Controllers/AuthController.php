<?php

namespace App\Http\Controllers;
use App\Models\Process;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(){
        return view('auth.login');
    }

    public function check(Request $request){
        $credentials=$request->validate([
                'email'=>['required'],
                'password'=>['required']
            ],
            [
            'email.required'=>'el correo es requerido',  
            'password.required'=>'La contraseña es requerida'  
            ]
        );

        if(Auth::attempt($credentials)){

            Process::create([
                'description' => 'Inicio de sesión',
                'modulo' => 'Auth',
                'codigo_modulo' => Auth::id(),
                'id_user' => Auth::id(),
                'user' => Auth::user()->name,
            ]);

            $request->session()->regenerate();
            return redirect()->intended('/');
        }
        return back()->withErrors([
            'email'=>'correo incorrecto',
            'password'=>'contraseña incorrecto',
        ]);
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

}
