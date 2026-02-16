<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function login()
    {
        return view('auth.login');
    }


    // public function register()
    // {
    //     return view('auth.register');
    // }


    public function loginSubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirection selon rôle
            $role = Auth::user()->role;
            if ($role === 'admin') {
                return view('admin.index');
            } elseif ($role === 'formateur') {
                return redirect()->route('formateur.dashboard');
            } else {
                return redirect()->route('index'); // etudiant
            }
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect'
        ])->onlyInput('email');
    }

    // Traite l'inscription
    // public function submitRegister(Request $request)
    // {
    //     $request->validate([
    //         'name' => 'required|min:3',
    //         'email' => 'required|email|unique:users,email',
    //         'password' => 'required|min:6',

    //     ]);

    //     $user = User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'password' => Hash::make($request->password),
    //         'role' => 'etudiant',
    //     ]);

    //     Auth::login($user);
    // }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
