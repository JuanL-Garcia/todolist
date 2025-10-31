<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;


class LoginController extends Controller
{
    /**
     * Formulario de login
     * 
     * @return \Illuminate\View\View
     */
    public function showLoginForm(){
        return view('auth.login');
    }

    /**
     * Request de inicio de sesion
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Iluminate\Validation\ValidationException
     */
    public function login(Request $request){
        //Valida datos
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required']
        ]);

        //Autentica al usuario
        if(Auth::attempt($credentials, $request->boolean('remember'))){
            $request->session()->regenerate(); //si remember me es correcto regenera la sesion

            return redirect()->intended('/dashboard');
        }
        //si usuario o pass incorrectos
        throw ValidationException::withMessages(['email' => 'Error al iniciar sesión, verifique su información']); //Mensaje de error
    }

    /**
     * Logout
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
