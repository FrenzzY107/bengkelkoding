<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Menampilkan halaman profil
    public function index()
    {
        $user = Auth::user();

        return view('profile.index', compact('user'));
    }

    // Mengubah password pengguna
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
                'different:current_password',
            ],
        ], [
            'current_password.required' =>
                'Password lama wajib diisi.',

            'current_password.current_password' =>
                'Password lama tidak sesuai.',

            'password.required' =>
                'Password baru wajib diisi.',

            'password.min' =>
                'Password baru minimal 6 karakter.',

            'password.confirmed' =>
                'Konfirmasi password baru tidak sesuai.',

            'password.different' =>
                'Password baru harus berbeda dari password lama.',
        ]);

        $user = Auth::user();

        $user->password = Hash::make($request->password);

        $user->save();

        $request->session()->regenerate();

        return redirect()
            ->route('profile.index')
            ->with('success', 'Password berhasil diubah!');
    }
}