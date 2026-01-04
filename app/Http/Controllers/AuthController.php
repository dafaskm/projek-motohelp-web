<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    
    public function showLogin() {
        return view('auth.login');
    }

    
    public function processLogin(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            
            if (Auth::user()->role === 'montir') {
                return redirect()->route('montir.dashboard');
            }
            return redirect()->route('customer.home');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    
    public function showRegister() {
        return view('auth.register');
    }

    
    public function processRegister(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string',
            'password' => 'required|min:6',
            'role' => 'required|in:customer,montir' 
        ]);

        
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role']
        ]);

        
        Auth::login($user);

        
        if ($user->role === 'montir') {
            return redirect()->route('montir.dashboard');
        }
        return redirect()->route('customer.home');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}