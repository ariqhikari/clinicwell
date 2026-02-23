<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Models\Master\Patient;
use App\Models\Transaction\MedicalCheckup;
use App\Models\Transaction\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $counters = [
            'patients' => Patient::query()->count(),
            'officers' => User::query()->count(),
            'medical_checkups' => MedicalCheckup::query()->count(),
            'payments' => Payment::query()->sum('total_biaya'),
        ];

        return response()->json([
            'data' => $counters
        ]);
    }
}
