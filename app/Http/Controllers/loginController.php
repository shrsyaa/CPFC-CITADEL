<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class loginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'message' => 'Email tidak ditemukan'
            ], 404);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Password salah'
            ], 401);
        }

        /* ===== CEK ACCESS STATUS ===== */
        if ($user->access_status === 'Pending') {
            return response()->json([
                'message' => 'Akun masih pending',
                'redirect' => '/pending'
            ], 403);
        }


        /* ===== LOGIN ===== */
        Auth::login($user);
        $request->session()->regenerate();

        ActivityLog::create([
            'user_id' => $user->user_id,
            'activity' => 'Login',
            'module' => 'Auth',
            'created_at' => now(),
        ]);

        // Token (optional, aman tetap dipakai)
        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'next_step' => 'mfa',
            'token' => $token
        ]);
    }

    public function logout(Request $request)
    {
        ActivityLog::create([
            'user_id' => Auth::user()->user_id,
            'activity' => 'Logout',
            'module' => 'Auth',
            'created_at' => now(),
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
