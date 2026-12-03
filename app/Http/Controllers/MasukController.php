<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class MasukController extends Controller
{
    public function index()
    {
        if (Session::has('login')) {
            if (Session::get('role') === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if (Session::get('role') === 'kasir') {
                return redirect()->route('kasir.kasir');
            }
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau password salah.');
        }

        if (!in_array($user->role, ['admin', 'kasir'])) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Role pengguna tidak valid.');
        }

        $request->session()->regenerate();

        Session::put('login', true);
        Session::put('user_id', $user->id);
        Session::put('email', $user->email);
        Session::put('role', $user->role);

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('kasir.kasir');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}