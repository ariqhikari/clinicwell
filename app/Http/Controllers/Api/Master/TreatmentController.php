<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Resources\Master\TreatmentResource;
use App\Models\Master\Treatment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TreatmentController extends Controller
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

        $treatments = Treatment::query()
            ->when(
                request('search'),
                fn ($q) => $q->where('id', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('nama', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('biaya', 'ILIKE', '%' . request('search') . '%')
            )
            ->orderBy($orderColumn)
            ->when(
                request('all'),
                fn ($q) => $q->get(),
                fn ($q) => $q->paginate(request('rowsPerPage'))
            );

        return TreatmentResource::collection($treatments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|unique:tindakan,nama',
            'biaya' => 'required',
        ]);

        $treatment = Treatment::create([
            'nama' => $request->nama,
            'biaya' => $request->biaya,
        ]);

        return response()->json([
            'data' => $treatment,
            'message' => 'Data tindakan berhasil ditambahkan'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Treatment $treatment)
    {
        return response()->json([
            'data' => $treatment
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Treatment $treatment)
    {
        $request->validate([
            'nama' => 'required|unique:tindakan,nama,' . $treatment->id,
            'biaya' => 'required',
        ]);

        $treatment->update([
            'nama' => $request->nama,
            'biaya' => $request->biaya,
        ]);

        return response()->json([
            'data' => $treatment,
            'message' => 'Data tindakan berhasil diubah'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Treatment $treatment)
    {

        try {
            if ($treatment->pembayaranTindakan->count() > 0) {
                return response()->json([
                    'message' => 'Data tindakan tidak bisa dihapus karena memiliki relasi dengan data pembayaran tindakan'
                ], Response::HTTP_BAD_REQUEST);
            }

            $treatment->delete();
            return response()->json([
                'data' => $treatment,
                'message' => 'Data tindakan berhasil dihapus'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }
}
