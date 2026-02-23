<?php

namespace App\Http\Controllers\Api\Transaction;

use App\Http\Controllers\Controller;
use App\Http\Resources\Transaction\PaymentResource;
use App\Models\Transaction\MedicineMedicalCheckup;
use App\Models\Transaction\Payment;
use App\Models\Transaction\TreatmentMedicalCheckup;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orderColumn = request('sortBy', 'created_at');
        if (!in_array($orderColumn, ['id', 'created_at'])) {
            $orderColumn = 'created_at';
        }
        $checkups = Payment::query()
            ->with([
                'pegawai',
                'rekamMedis',
                'rekamMedis.pasien',
            ])
            ->when(
                request('search'),
                fn ($q) =>  $q->where('id', 'ILIKE', '%' . request('search') . '%')
                // ->orWhere('keluhan', 'ILIKE', '%' . request('search') . '%')
                // ->orWhereHas(
                //     'pegawai',
                //     fn ($q) => $q->where('nama', 'ILIKE', '%' . request('search') . '%')
                // )
                // ->orWhereHas(
                //     'pasien',
                //     fn ($q) => $q->where('nama', 'ILIKE', '%' . request('search') . '%')
                // )
            )
            ->orderBy($orderColumn)
            ->when(
                request('all'),
                fn ($q) => $q->get(),
                fn ($q) => $q->paginate(request('rowsPerPage'))
            );

        return PaymentResource::collection($checkups);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'id_rekam_medis' => 'required|unique:pembayaran,id_rekam_medis',
        ];

        $request->validate($rules);

        try {
            DB::beginTransaction();

            $payment = Payment::create([
                'id_pegawai' => Auth::user()->id,
                'id_rekam_medis' => $request->id_rekam_medis,
                'bpjs' => $request->bpjs ? 1 : 0,
                'teraphy' => $request->teraphy,
                'total_tindakan' => $request->total_tindakan,
                'total_obat' => $request->total_obat,
                'total_biaya' => $request->total_biaya,
                'uang_dibayar' => $request->uang_dibayar,
                'uang_kembali' => $request->uang_kembali,
            ]);

            DB::commit();

            return response()->json([
                'data' => $payment,
                'message' => 'Data Pembayaran berhasil ditambahkan'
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
    public function show(Payment $payment)
    {
        return response()->json([
            'data' => $payment->load([
                'pegawai',
                'rekamMedis',
                'rekamMedis.pasien',
                'rekamMedis.pegawai',
                'rekamMedis.tindakan',
                'rekamMedis.tindakan.tindakan',
                'rekamMedis.obat',
                'rekamMedis.obat.obat',
            ])
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        $rules = [
            'id_rekam_medis' => 'required|unique:pembayaran,id_rekam_medis',
        ];

        $request->validate($rules);

        try {
            $payment->update([
                'id_pegawai' => Auth::user()->id,
                'id_rekam_medis' => $request->id_rekam_medis,
                'bpjs' => $request->bpjs ? 1 : 0,
                'teraphy' => $request->teraphy,
                'total_tindakan' => $request->total_tindakan,
                'total_obat' => $request->total_obat,
                'total_biaya' => $request->total_biaya,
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
                                'id_pembayaran' => $payment->id,
                                'id_tindakan' => $value['id_tindakan'],
                            ]);
                    } else {
                        TreatmentMedicalCheckup::create([
                            'id_pembayaran' => $payment->id,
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
                                'id_pembayaran' => $payment->id,
                                'id_obat' => $value['id_obat'],
                                'jumlah' => $value['jumlah'],
                            ]);
                    } else {
                        MedicineMedicalCheckup::create([
                            'id_pembayaran' => $payment->id,
                            'id_obat' => $value['id_obat'],
                            'jumlah' => $value['jumlah'],
                        ]);
                    }
                }
            }

            return response()->json([
                'data' => $payment,
                'message' => 'Data Pembayaran berhasil diubah'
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
    public function destroy(Payment $payment)
    {
        try {
            $payment->delete();

            return response()->json([
                'data' => $payment,
                'message' => 'Data Pembayaran berhasil dihapus'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }
}
