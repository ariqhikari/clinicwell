<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Resources\Master\PatientResource;
use App\Models\Master\Patient;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orderColumn = request('sortBy', 'created_at');
        if (!in_array($orderColumn, ['id', 'nama', 'created_at'])) {
            $orderColumn = 'created_at';
        }

        $patients = Patient::query()
            ->when(
                request('search'),
                fn ($q) => $q->where('id', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('nik', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('nama', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('jenis_kelamin', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('tanggal_lahir', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('no_telepon', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('alamat', 'ILIKE', '%' . request('search') . '%')
            )
            ->orderBy($orderColumn)
            ->when(
                request('all'),
                fn ($q) => $q->get(),
                fn ($q) => $q->paginate(request('rowsPerPage'))
            );

        return PatientResource::collection($patients);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'nik' => 'required|string|unique:pasien,nik',
            'nama' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required',
            'no_telepon' => 'required',
            'alamat' => 'required|string',
        ];

        $request->validate($rules);

        try {
            $patient = Patient::create([
                'nik' => $request->nik,
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
            ]);

            return response()->json([
                'data' => $patient,
                'message' => 'Data pasien berhasil ditambahkan'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        return response()->json([
            'data' => $patient
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patient $patient)
    {
        $rules = [
            'nik' => 'required|string|unique:pasien,nik,' . $patient->id,
            'nama' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required',
            'no_telepon' => 'required',
            'alamat' => 'required|string',
        ];

        $request->validate($rules);

        try {
            $patient->update([
                'nik' => $request->nik,
                'nama' => $request->nama,
                'jenis_kelamin' => $request->jenis_kelamin,
                'tanggal_lahir' => $request->tanggal_lahir,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
            ]);

            return response()->json([
                'data' => $patient,
                'message' => 'Data pasien berhasil diubah'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient)
    {
        try {
            if ($patient->rekamMedis->count() > 0) {
                return response()->json([
                    'message' => 'Data pasien tidak dapat dihapus karena sudah memiliki data rekam medis'
                ], Response::HTTP_BAD_REQUEST);
            }

            $patient->delete();

            return response()->json([
                'data' => $patient,
                'message' => 'Data pasien berhasil dihapus'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }
}
