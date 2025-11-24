<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class authcontroller extends Controller
{
     public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6'
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json(['message' => 'User created'], 201);
    }

    // LOGIN (session-based)
    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json(['error' => 'Invalid login'], 401);
        }

        return response()->json(['message' => 'Login success']);
    }

    // LOGOUT
    public function logout()
    {
        Auth::logout();
        return response()->json(['message' => 'Logged out']);
    }

}
