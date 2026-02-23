<?php

namespace App\Http\Controllers\Api\Master;

use App\Enums\RoleType;
use App\Http\Controllers\Controller;
use App\Http\Resources\Master\OfficerResource;
use App\Models\Auth\User;
use App\Models\Master\ScheduleDoctor;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Enum;
use Maatwebsite\Excel\Facades\Excel;

class OfficerController extends Controller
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

        $orderDirection = request('sortType', 'desc');
        if (!in_array($orderDirection, ['asc', 'desc'])) {
            $orderDirection = 'desc';
        }

        $officers = User::query()
            ->when(
                request('search'),
                fn ($q) => $q->where('id', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('nama', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('sip', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('str', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('email', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('no_telepon', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('role', 'ILIKE', '%' . request('search') . '%')
            )
            ->orderBy($orderColumn, $orderDirection)
            ->when(
                request('all'),
                fn ($q) => $q->get(),
                fn ($q) => $q->paginate(request('rowsPerPage'))
            );

        return OfficerResource::collection($officers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'nama' => 'required|string',
            'sip' => 'required|string|unique:pegawai,sip',
            'str' => 'required|string|unique:pegawai,str',
            'email' => 'required|email|unique:pegawai,email',
            'password' => 'required|min:8',
            'no_telepon' => 'required',
            'alamat' => 'required|string',
            'role' => ['required', new Enum(RoleType::class)],
        ];

        $request->validate($rules);

        try {
            DB::beginTransaction();

            $officer = User::create([
                'nama' => $request->nama,
                'email' => $request->email,
                'sip' => $request->sip,
                'str' => $request->str,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
                'role' => $request->role,
                'password' => Hash::make($request->password),
            ]);

            // if ($request->role == "Dokter") {
            //     $this->generateSchedule($officer);
            // }

            DB::commit();

            return response()->json([
                'data' => $officer,
                'message' => "Data pegawai berhasil ditambahkan"
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function generateSchedule(User $officer)
    {
        $schedules = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];

        foreach ($schedules as $schedule) {
            ScheduleDoctor::create(
                [
                    'id_pegawai' => $officer->id,
                    'hari' => $schedule,
                ],
            );
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $officer)
    {
        return response()->json([
            'data' => $officer->load(['jadwal'])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User  $officer)
    {
        $rules = [
            'nama' => 'required|string',
            'sip' => 'required|string|unique:pegawai,sip,' . $officer->id,
            'str' => 'required|string|unique:pegawai,str,' . $officer->id,
            'email' => 'required|email|unique:pegawai,email,' . $officer->id,
            'no_telepon' => 'required',
            'alamat' => 'required|string',
            'role' => ['required', new Enum(RoleType::class)],
        ];

        $request->validate($rules);

        try {
            DB::beginTransaction();

            $officer = User::query()
                ->where('id', $request->id)
                ->first();

            $officer->update([
                'nama' => $request->nama,
                'email' => $request->email,
                'sip' => $request->sip,
                'str' => $request->str,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
                'role' => $request->role,
            ]);

            if (isset($request->password)) {
                $officer->update([
                    'password' => Hash::make($request->password)
                ]);
            }

            DB::commit();

            return response()->json([
                'data' => $officer,
                'message' => "Data pegawai berhasil diubah"
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }

    public function updateSchedule(Request $request, User  $officer)
    {
        try {
            DB::beginTransaction();

            $jadwal = $officer->jadwal;

            if (isset($request->jadwal)) {
                $requestJadwal = json_decode($request->jadwal, true);
                $existingTreatment = [];

                foreach ($requestJadwal as $value) {
                    if (in_array($value['hari'], $existingTreatment)) {
                        throw new Exception('Data hari tidak boleh sama.');
                    }

                    $existingTreatment[] = $value['hari'];

                    if (isset($value['id'])) {
                        $jadwal->where('hari', $value['hari'])->first()->update([
                            'ruangan' => $value['ruangan'],
                            'waktu_mulai' => $value['waktu_mulai'],
                            'waktu_selesai' => $value['waktu_selesai'],
                        ]);
                    } else {
                        ScheduleDoctor::create(
                            [
                                'id_pegawai' => $officer->id,
                                'hari' => $value['hari'],
                                'ruangan' => $value['ruangan'],
                                'waktu_mulai' => $value['waktu_mulai'],
                                'waktu_selesai' => $value['waktu_selesai'],
                            ],
                        );
                    }
                }
            }

            // $jadwal = $officer->jadwal;

            // // ubah json ke array
            // $requestJadwal = json_decode($request->jadwal, true);

            // foreach ($requestJadwal as $schedule) {
            //     $jadwal->where('hari', $schedule['hari'])->first()->update([
            //         'ruangan' => $schedule['ruangan'],
            //         'waktu_mulai' => $schedule['waktu_mulai'],
            //         'waktu_selesai' => $schedule['waktu_selesai'],
            //     ]);
            // }

            DB::commit();

            return response()->json([
                'data' => $officer,
                'message' => 'Data jadwal berhasil diubah'
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User  $officer)
    {
        try {
            if ($officer->rekamMedis->count() > 0) {
                return response()->json([
                    'message' => 'Data pegawai tidak dapat dihapus karena sudah memiliki data rekam medis'
                ], Response::HTTP_BAD_REQUEST);
            }

            if ($officer->role == "Dokter") {
                $officer->jadwal()->delete();
            }

            $officer->delete();

            return response()->json([
                'data' => $officer,
                'message' => 'Data pegawai berhasil dihapus'
            ]);
        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }
}
