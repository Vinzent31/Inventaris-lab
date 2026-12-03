<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    

public function showLogin()
{
    return view('admin.auth.login');
}


    public function login(Request $request)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'nama.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $admin = Admin::where('nama', $request->nama)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()
                ->withInput($request->only('nama'))
                ->withErrors([
                    'login' => 'Username atau password salah.',
                ]);
        }

        // Buat session login baru
        $request->session()->regenerate();

        $request->session()->put([
            'admin_id' => $admin->id,
            'admin_nama' => $admin->nama,
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin_id',
            'admin_nama',
        ]);

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}