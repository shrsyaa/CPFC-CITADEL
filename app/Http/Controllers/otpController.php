<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class otpController extends Controller
{
    public function choose() {
        return view('login.mfa-choice');
    }
    public function setMethod(Request $request)
    {
        $request->validate([
            'email'  => 'required|email',
            'method' => 'required|in:auth,email,wa',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        $user->mfa_method = $request->method;
        $user->save();

        // redirect sesuai method
        return response()->json([
            'status' => true,
            'redirect' =>
                $request->method === 'auth' ? route('auth.login') : route('otp.login')
        ]);
    }
    public function authLogin() {
        return view('login.auth-login');
    }

    public function otpLogin() {
        return view('login.otp-login');
    }

    public function otpWA() {
        return view('login.otp-wa');
    }

    public function sendEmailOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        $otp = rand(100000, 999999);

        $user->otp_code = $otp;
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();

        Mail::raw("Kode OTP login Anda: $otp", function($msg) use ($user) {
            $msg->to($user->email)->subject('Kode OTP Login CPFC Citadel');
        });

        return response()->json(['status' => true, 'message' => 'OTP telah dikirim']);
    }
    public function verifyEmailOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !$user->otp_code) {
            return response()->json(['status' => false, 'message' => 'OTP tidak valid'], 400);
        }

        if ($user->otp_expires_at < now()) {
            return response()->json(['status' => false, 'message' => 'OTP kedaluwarsa'], 400);
        }

        if ($user->otp_code != $request->otp) {
            return response()->json(['status' => false, 'message' => 'OTP salah'], 400);
        }

        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Login berhasil',
            'redirect' => route('dashboard')
        ]);
    }
}