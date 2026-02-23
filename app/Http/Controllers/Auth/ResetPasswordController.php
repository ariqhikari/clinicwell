<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Auth\PasswordReset;
use App\Models\Auth\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class ResetPasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, string $token)
    {
        $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        try {
            $email = PasswordReset::query()
                ->where('token', $token)
                ->first('email')
                ->pluck('email');

            $user = User::query()
                ->where('email', $email)
                ->firstOrFail();

            $user->password = Hash::make($request->password);

            $user->save();

            return response()->json([
                'message' => 'Reset Password Successfully'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'messsage' => $e->getMessage()
            ]);
        }
    }
}
