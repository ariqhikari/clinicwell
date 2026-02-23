<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\Auth\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{
    /**
     * @throws ValidationException
     */
    public function update(Request $request)
    {
        $profile = Auth::user();

        $rules = [
            'nama' => 'required|string',
            'no_telepon' => 'required',
            'alamat' => 'required|string',
        ];

        $request->validate($rules);

        try {
            DB::beginTransaction();

            $profile->update([
                'nama' => $request->nama,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
            ]);

            if (isset($request->password)) {
                $profile->update([
                    'password' => Hash::make($request->password)
                ]);
            }

            DB::commit();

            return response()->json([
                'data' => $profile,
                'message' => "Data pegawai berhasil diubah"
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }

    public function user(Request $request)
    {
        $user = $request->user()->load(['jadwal']);

        return $this->successResponse($user, 'User found');
    }
}
