<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();

            if ($user->is_super_admin) {
                return redirect()->route('super-admin.dashboard');
            }

            // Redirect to tenant dashboard if they belong to one
            if ($user->tenant) {
                $subdomain = $user->tenant->slug;
                $host = $request->getHost();
                $mainDomain = 'localhost'; // Default for local dev
                
                // For local dev, use query parameter to avoid 404 subdomain issues
                if ($host === $mainDomain || $host === '127.0.0.1') {
                    return redirect()->route('dashboard', ['tenant' => $subdomain]);
                }
            }

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $isSuperAdmin = Auth::user() ? Auth::user()->is_super_admin : false;
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return $isSuperAdmin ? redirect('/admin/login') : redirect('/login');
    }
}
