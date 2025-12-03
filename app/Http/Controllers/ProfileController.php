<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        // Devolver la vista correspondiente según el rol
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return view('admin.profile');
        }

        if (method_exists($user, 'isDocente') && $user->isDocente()) {
            return view('docente.profile');
        }

        return view('student.profile');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:usersE,email,' . $user->id,
            'avatar' => 'nullable|image|max:2048',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->profile_image = '/storage/' . $avatarPath;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        // Redirigir según rol para mantener consistencia en rutas
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return redirect()->route('admin.profile.edit')->with('success', 'Perfil actualizado correctamente.');
        }

        if (method_exists($user, 'isDocente') && $user->isDocente()) {
            return redirect()->route('docente.profile.edit')->with('success', 'Perfil actualizado correctamente.');
        }

        return redirect()->route('student.profile.edit')->with('success', 'Perfil actualizado correctamente.');
    }
}
