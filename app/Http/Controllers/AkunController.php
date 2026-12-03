<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AkunController extends Controller
{
    public function index()
    {
        $akunKasir = User::where('role', 'kasir')
            ->latest('id')
            ->paginate(10);

        return view('akun.index', compact('akunKasir'));
    }

    public function create()
    {
        return view('akun.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'kasir',
        ]);

        return redirect()
            ->route('admin.kelolaakun')
            ->with('success', 'Akun kasir berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $akun = User::where('role', 'kasir')->findOrFail($id);

        return view('akun.edit', compact('akun'));
    }

    public function update(Request $request, $id)
    {
        $akun = User::where('role', 'kasir')->findOrFail($id);

        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($akun->id),
            ],
            'password' => ['nullable', 'min:6', 'confirmed'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $akun->email = $validated['email'];

        if (!empty($validated['password'])) {
            $akun->password = Hash::make($validated['password']);
        }

        $akun->save();

        return redirect()
            ->route('admin.kelolaakun')
            ->with('success', 'Akun kasir berhasil diubah.');
    }

    public function destroy($id)
    {
        $akun = User::where('role', 'kasir')->findOrFail($id);

        $akun->delete();

        return redirect()
            ->route('admin.kelolaakun')
            ->with('success', 'Akun kasir berhasil dihapus.');
    }
}