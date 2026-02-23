<?php

namespace App\Http\Controllers\Api\Transaction;

use App\Http\Controllers\Controller;
use App\Http\Resources\Transaction\MedicalCheckupResource;
use App\Models\Transaction\MedicalCheckup;
use App\Models\Transaction\MedicineMedicalCheckup;
use App\Models\Transaction\Payment;
use App\Models\Transaction\TreatmentMedicalCheckup;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class MedicalCheckupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orderColumn = request('sortBy', 'created_at');
        if (!in_array($orderColumn, ['id', 'name', 'created_at'])) {
            $orderColumn = 'created_at';
        }
        $checkups = MedicalCheckup::query()
            ->with([
                'pegawai',
                'pasien',
                'tindakan',
                'tindakan.tindakan',
                'obat',
                'obat.obat',
            ])
            ->when(
                request('search'),
                fn ($q) =>  $q->where('id', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('keluhan', 'ILIKE', '%' . request('search') . '%')
                    ->orWhereHas(
                        'pegawai',
                        fn ($q) => $q->where('nama', 'ILIKE', '%' . request('search') . '%')
                    )
                    ->orWhereHas(
                        'pasien',
                        fn ($q) => $q->where('nama', 'ILIKE', '%' . request('search') . '%')
                    )
            )
            ->orderBy($orderColumn)
            ->when(
                request('all'),
                fn ($q) => $q->get(),
                fn ($q) => $q->paginate(request('rowsPerPage'))
            );

        return MedicalCheckupResource::collection($checkups);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'id_pegawai' => 'required',
            'id_pasien' => 'required',
        ];

        $request->validate($rules);

        try {
            DB::beginTransaction();

            $medicalCheckup = MedicalCheckup::create([
                'id_pegawai' => $request->id_pegawai,
                'id_pasien' => $request->id_pasien,
                'keluhan' => $request->keluhan,
                'konsumsi_obat_saat_ini' => $request->konsumsi_obat_saat_ini,
                'alergi_obat' => $request->alergi_obat,
                'riwayat_penyakit_dahulu' => $request->riwayat_penyakit_dahulu,
                'kesadaran' => $request->kesadaran,
                'tekanan_darah' => $request->tekanan_darah,
                'nadi' => $request->nadi,
                'pernafasan' => $request->pernafasan,
                'suhu' => $request->suhu,
                'saturasi' => $request->saturasi,
                'fisik' => $request->fisik,
                'assesment' => $request->assesment,
                'plan' => $request->plan,
            ]);

            if (isset($request->tindakan)) {
                $requestTindakan = json_decode($request->tindakan, true);
                $existingTreatment = [];

                foreach ($requestTindakan as $value) {
                    if ($value['id_tindakan'] == null) {
                        continue;
                    }

                    if (in_array($value['id_tindakan'], $existingTreatment)) {
                        throw new Exception('Data tindakan tidak boleh sama.');
                    }

                    $existingTreatment[] = $value['id_tindakan'];

                    $treatments[] = $value['id_tindakan'];

                    if (isset($value['id'])) {
                        TreatmentMedicalCheckup::query()
                            ->where('id', $value['id'])
                            ->update([
                                'id_rekam_medis' => $medicalCheckup->id,
                                'id_tindakan' => $value['id_tindakan'],
                            ]);
                    } else {
                        TreatmentMedicalCheckup::create([
                            'id_rekam_medis' => $medicalCheckup->id,
                            'id_tindakan' => $value['id_tindakan'],
                        ]);
                    }
                }
            }

            if (isset($request->obat)) {
                $requestObat = json_decode($request->obat, true);
                $existingTreatment = [];

                foreach ($requestObat as $value) {
                    if ($value['id_obat'] == null) {
                        continue;
                    }

                    if (in_array($value['id_obat'], $existingTreatment)) {
                        throw new Exception('Data obat tidak boleh sama.');
                    }

                    $existingTreatment[] = $value['id_obat'];

                    $treatments[] = $value['id_obat'];
                    $quantities[] = intval($value['jumlah']);

                    if (isset($value['id'])) {
                        MedicineMedicalCheckup::query()
                            ->where('id', $value['id'])
                            ->update([
                                'id_rekam_medis' => $medicalCheckup->id,
                                'id_obat' => $value['id_obat'],
                                'jumlah' => $value['jumlah'],
                            ]);
                    } else {
                        MedicineMedicalCheckup::create([
                            'id_rekam_medis' => $medicalCheckup->id,
                            'id_obat' => $value['id_obat'],
                            'jumlah' => $value['jumlah'],
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'data' => $medicalCheckup,
                'message' => 'Data rekam medis berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(MedicalCheckup $medicalCheckup)
    {
        return response()->json([
            'data' => $medicalCheckup->load([
                'pegawai',
                'pasien',
                'tindakan',
                'tindakan.tindakan',
                'obat',
                'obat.obat',
            ]),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MedicalCheckup $medicalCheckup)
    {
        $rules = [
            'id_pegawai' => 'required',
            'id_pasien' => 'required',
        ];

        $request->validate($rules);

        try {
            $medicalCheckup->update([
                'id_pegawai' => $request->id_pegawai,
                'id_pasien' => $request->id_pasien,
                'keluhan' => $request->keluhan,
                'konsumsi_obat_saat_ini' => $request->konsumsi_obat_saat_ini,
                'alergi_obat' => $request->alergi_obat,
                'riwayat_penyakit_dahulu' => $request->riwayat_penyakit_dahulu,
                'kesadaran' => $request->kesadaran,
                'tekanan_darah' => $request->tekanan_darah,
                'nadi' => $request->nadi,
                'pernafasan' => $request->pernafasan,
                'suhu' => $request->suhu,
                'saturasi' => $request->saturasi,
                'fisik' => $request->fisik,
                'assesment' => $request->assesment,
                'plan' => $request->plan,
            ]);

            if (isset($request->tindakan)) {
                $requestTindakan = json_decode($request->tindakan, true);
                $existingTreatment = [];

                foreach ($requestTindakan as $value) {
                    if ($value['id_tindakan'] == null) {
                        continue;
                    }

                    if (in_array($value['id_tindakan'], $existingTreatment)) {
                        throw new Exception('Data tindakan tidak boleh sama.');
                    }

                    $existingTreatment[] = $value['id_tindakan'];

                    $treatments[] = $value['id_tindakan'];

                    if (isset($value['id'])) {
                        TreatmentMedicalCheckup::query()
                            ->where('id', $value['id'])
                            ->update([
                                'id_rekam_medis' => $medicalCheckup->id,
                                'id_tindakan' => $value['id_tindakan'],
                            ]);
                    } else {
                        TreatmentMedicalCheckup::create([
                            'id_rekam_medis' => $medicalCheckup->id,
                            'id_tindakan' => $value['id_tindakan'],
                        ]);
                    }
                }
            }

            if (isset($request->obat)) {
                $requestObat = json_decode($request->obat, true);
                $existingTreatment = [];

                foreach ($requestObat as $value) {
                    if ($value['id_obat'] == null) {
                        continue;
                    }

                    if (in_array($value['id_obat'], $existingTreatment)) {
                        throw new Exception('Data obat tidak boleh sama.');
                    }

                    $existingTreatment[] = $value['id_obat'];

                    $treatments[] = $value['id_obat'];
                    $quantities[] = intval($value['jumlah']);

                    if (isset($value['id'])) {
                        MedicineMedicalCheckup::query()
                            ->where('id', $value['id'])
                            ->update([
                                'id_rekam_medis' => $medicalCheckup->id,
                                'id_obat' => $value['id_obat'],
                                'jumlah' => $value['jumlah'],
                            ]);
                    } else {
                        MedicineMedicalCheckup::create([
                            'id_rekam_medis' => $medicalCheckup->id,
                            'id_obat' => $value['id_obat'],
                            'jumlah' => $value['jumlah'],
                        ]);
                    }
                }
            }

            return response()->json([
                'data' => $medicalCheckup,
                'message' => 'Data rekam medis berhasil diubah'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MedicalCheckup $medicalCheckup)
    {
        try {
            // cek apakah berelasi dengan pembayaran atau tidak
            $payment = Payment::where('id_rekam_medis', $medicalCheckup->id)->first();
            if ($payment) {
                return response()->json([
                    'message' => 'Data rekam medis tidak dapat dihapus karena sudah memiliki data pembayaran'
                ], Response::HTTP_BAD_REQUEST);
            }

            $medicalCheckup->tindakan()->delete();
            $medicalCheckup->obat()->delete();
            $medicalCheckup->delete();

            return response()->json([
                'data' => $medicalCheckup,
                'message' => 'Data rekam medis berhasil dihapus'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }
}
