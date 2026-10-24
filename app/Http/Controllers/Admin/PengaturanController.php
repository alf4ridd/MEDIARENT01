<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.pengaturan.index', ['user' => $request->user()]);
    }

    public function profil(Request $request)
    {
        $user = $request->user();

        $data = $request->validateWithBag('profil', [
            'name'     => ['required', 'string', 'max:100'],
            'username' => ['required', 'alpha_dash', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'email'    => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        // forceFill: aman walau kolom belum masuk $fillable di model User
        $user->forceFill($data)->save();

        return redirect()->route('admin.pengaturan')->with('success', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request)
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.different'                => 'Kata sandi baru harus berbeda dari yang sekarang.',
        ]);

        $request->user()->forceFill(['password' => Hash::make($data['password'])])->save();

        return redirect()->route('admin.pengaturan')->with('success', 'Kata sandi berhasil diubah.');
    }
}