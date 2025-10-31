<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * Muestra el formulario de registro.
     * 
     * @return \Illuminate\View\View
     */
    public function showRegistrationForm(){
        return view('auth.register');
    }

    /**
     * Genera el registro de un usuario
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function register(Request $request){
        //Valida datos de entrada
        $validator = Validator::make($request->all(),[
            'name'     => ['required', 'string', 'max:120'],
            'email'    => ['required', 'string', 'email', 'max:180', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], //confirmed valida que exista un campo 'confirme su password'
        ],[
            'name.required' => 'Por favor, ingresa tu nombre.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Ingresa una dirección de correo electrónico válida.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);
        
        if($validator->fails()){
            return  redirect()
                    ->back()
                    ->withErrors($validator)
                    ->withInput();
        }

        //Registra un nuevo usuario
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password)
        ]);

        //forza el inicio de sesion una vez registrado el usuario
        Auth::login($user);

        //redirige al dashboard del usuario
        return redirect()->route('dashboard');
    }
}
