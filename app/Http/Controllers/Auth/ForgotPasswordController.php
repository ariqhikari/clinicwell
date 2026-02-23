<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Auth\PasswordReset;
use App\Models\Auth\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            // 'doctor_license' => 'required|string'
        ]);

        try {
            $user = User::query()
                ->with(['doctor'])
                ->where('email', $request->email)
                // ->whereHas('doctor', fn($q) => $q->where('doctor_license', $request->doctor_license))
                ->firstOrFail();

            if ($user) {
                $token = Str::random(30);
                PasswordReset::create([
                    'email' => $request->email,
                    'token' => $token
                ]);

                return response()->json([
                    'data' => [
                        'token' => $token,
                        'email' => $user->email,
                    ],
                    'message' => 'Forgot Password Successfully'
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
