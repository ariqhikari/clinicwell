<?php

namespace App\Http\Controllers\Api;

use App\Enums\DoctorType;
use App\Exports\Reports\SalesReportExport;
use App\Http\Controllers\Controller;
use App\Models\Transaction\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use stdClass;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // buatkan query untuk mengambil data laporan dengan kolom nama dokter, total pelayanan, total tindakan, total obat, total biaya, dari tabel payment dan medical checkup
        $reports = DB::table('pembayaran')
            ->join('rekam_medis', 'pembayaran.id_rekam_medis', '=', 'rekam_medis.id')
            ->join('pegawai', 'rekam_medis.id_pegawai', '=', 'pegawai.id')
            ->select('pegawai.nama as nama_dokter',  DB::raw('COUNT(rekam_medis.id) as total_pelayanan'),  DB::raw('SUM(pembayaran.total_tindakan) as total_tindakan'), DB::raw('SUM(pembayaran.total_obat) as total_obat'), DB::raw('SUM(pembayaran.total_biaya) as total_biaya'))
            ->whereBetween('pembayaran.created_at', [$request->get('start_date'), $request->get('end_date')])
            ->groupBy('pegawai.nama')
            ->get();

        return response()->json([
            'data' => $reports,
        ]);
    }
}
