<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Http\Resources\Master\MedicineResource;
use App\Models\Master\Medicine;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MedicineController extends Controller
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

        $medicines = Medicine::query()
            ->when(
                request('search'),
                fn ($q) => $q->where('id', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('nama', 'ILIKE', '%' . request('search') . '%')
                    ->orWhere('harga', 'ILIKE', '%' . request('search') . '%')
            )
            ->orderBy($orderColumn)
            ->when(
                request('all'),
                fn ($q) => $q->get(),
                fn ($q) => $q->paginate(request('rowsPerPage'))
            );

        return MedicineResource::collection($medicines);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|unique:obat,nama',
            'harga' => 'required',
        ]);

        $medicine = Medicine::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
        ]);

        return response()->json([
            'data' => $medicine,
            'message' => 'Data obat berhasil ditambahkan'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        return response()->json([
            'data' => $medicine
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'nama' => 'required|unique:obat,nama,' . $medicine->id,
            'harga' => 'required',
        ]);

        $medicine->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
        ]);

        return response()->json([
            'data' => $medicine,
            'message' => 'Data obat berhasil diubah'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine)
    {

        try {
            if ($medicine->pembayaranObat->count() > 0) {
                return response()->json([
                    'message' => 'Data obat tidak bisa dihapus karena memiliki relasi dengan data pembayaran obat'
                ], Response::HTTP_BAD_REQUEST);
            }

            $medicine->delete();
            return response()->json([
                'data' => $medicine,
                'message' => 'Data obat berhasil dihapus'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ]);
        }
    }
}
