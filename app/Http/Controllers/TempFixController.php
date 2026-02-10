<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TempFixController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }
    
    public function doLogin(Request $request)
    {
        // Connexion simple pour tester
        if ($request->email === 'admin@test.com' && $request->password === 'password') {
            // Créer une session manuelle
            $request->session()->put('user', [
                'name' => 'Admin Test',
                'email' => 'admin@test.com'
            ]);
            return redirect('/dashboard');
        }
        
        return back()->with('error', 'Identifiants incorrects');
    }
    
    public function dashboard()
    {
        if (!session('user')) {
            return redirect('/login');
        }
        
        return view('dashboard', ['user' => session('user')]);
    }
}