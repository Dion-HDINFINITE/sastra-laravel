<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $creds = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $remember = $request->has('remember'); // Fitur Remember Me

        // Coba login dengan username
        if (Auth::attempt(['username' => $creds['username'], 'password' => $creds['password']], $remember)) {
            $request->session()->regenerate();
            
            // Debug: cek apakah user sudah login
            \Log::info('User logged in: ' . auth()->user()->username);
            
            // Redirect ke app (bukan portal)
            return redirect('/app');
        }

        return back()->withErrors(['username' => 'Username atau password salah!'])->withInput();
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|unique:users,username|min:3|max:50',
            'password' => 'required|min:6',
            'name' => 'nullable|string|max:100'
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'name' => $validated['name'] ?? $validated['username'],
            'email' => $validated['username'] . '@sastra.local', // Email dummy
            'password' => Hash::make($validated['password'])
        ]);

        // Auto login setelah register
        Auth::login($user);

        return redirect()->route('portal')->with('success', 'Akun berhasil dibuat!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}