<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Halaman Login
    public function loginView()
    {
        return view('welcome');
    }

    // Proses Login
    public function loginStore(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (auth()->attempt($credentials)) {
            return redirect()->route('home');
        }

        return redirect()->back()->with(
            'error',
            'Username atau Password Salah!'
        );
    }

    // Halaman Register
    public function registerView()
    {
        return view('register');
    }

    // Proses Register
    public function registerStore(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:4',
        ], [
            'username.unique' => 'Username sudah digunakan!',
            'password.min' => 'Password minimal 4 karakter!',
            'nama.required' => 'Nama wajib diisi!',
            'username.required' => 'Username wajib diisi!',
            'password.required' => 'Password wajib diisi!',
        ]);

        User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silahkan login!');
    }

    // Logout
    public function logout()
    {
        auth()->logout();

        return redirect()->route('login');
    }
}