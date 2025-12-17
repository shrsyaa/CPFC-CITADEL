<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationMethodController extends Controller
{
    public function setMethod(Request $request)
    {
        $request->validate([
            'method' => 'required|in:authenticator.email,whatsapp'
        ]);

        $user = Auth::user();

        return response()->json([
            'status' => 'success',
            'selected_method' => $request->method
        ]);
    }
}
