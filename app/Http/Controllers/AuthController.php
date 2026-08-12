<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

//afficher le formulaire d'inscription
    public function showregisterForm(){
        return view('auth.register');
    }

    // traiter l'inscription

    public function register(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $user = User::create(
            [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password'=>Hash::make($validated['password']),
            ]
        );

        Auth::login($user);

        return redirect()->route('tasks.index')
        ->with('success' , 'Bienvenue' . $user->name);
    }

    //afficher le formulaire de connexion

    public function showLoginForm(){
        return view('auth.login');
    }

    // traiter la connexion
    public function login(Request $request){
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',

        ]);

        if(Auth::attempt($credentials , $request->has('remember'))){
            $request->session()->regenerate();
            return redirect()->route('tasks.index')
            ->with('success' , 'bonjour' . Auth::user()->name);
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect .',
        ])->onlyInput('email');

    }

    // deconnexion
    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
        ->with('success' , 'A bientot');

    }
}
