<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\PasswordReset;
use Carbon\Carbon;


class resetPasswordController extends Controller
{
    public function index()
    {
        return view('login.forgot-pw');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['message' => 'Email tidak ditemukan'], 404);
        }

        $otp = rand(100000, 999999);

        // Simpan ke password_resets
        PasswordReset::updateOrCreate(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'is_verified' => false,
                'expires_at' => Carbon::now()->addMinutes(5)
            ]
        );

        // KIRIM EMAIL
        Mail::raw("Kode OTP Anda adalah: $otp", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Kode OTP Reset Password');
        });

        return response()->json([
            'message' => 'OTP telah dikirim ke email Anda',
            'redirect' => '/otp?email=' . $request->email
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required'
        ]);

        $reset = PasswordReset::where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$reset) {
            return response()->json(['message' => 'OTP salah'], 400);
        }

        if ($reset->expires_at < now()) {
            return response()->json(['message' => 'OTP sudah kadaluwarsa'], 400);
        }

        $reset->update(['is_verified' => true]);

        return response()->json(['message' => 'OTP berhasil diverifikasi']);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'new_password' => 'required|min:6'
        ]);

        $reset = PasswordReset::where('email', $request->email)
            ->where('is_verified', true)
            ->first();

        if (!$reset) {
            return response()->json(['message' => 'OTP belum diverifikasi'], 400);
        }

        User::where('email', $request->email)
            ->update([
                'password' => Hash::make($request->new_password)
            ]);

        // hapus token reset
        $reset->delete();
    


        return response()->json(['message' => 'Password berhasil direset']);
    }
}
