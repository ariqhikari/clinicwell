<?php

namespace App\Services;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class PharmacyService
{
    protected $url;
    protected $token;

    public function __construct()
    {
        $this->url = config('services.pharmacy.url');
        $this->token = config('services.pharmacy.token');
    }

    public function createTransaction(array $request)
    {
        $data = [
            'token' => bcrypt($request['code']. $this->token),
            // Hash::make($request['code'] . $this->token),
            // 'token' => $this->token,
            'external_id' => $request['code'],
            'pic' => $request['pic'],
            'customer' => $request['customer_name'],
            'doctor' => $request['doctor_name'],
            'created_at' => $request['created_at'],
            'recipe_source' => 'clinic',
            'medicine' => $request['medicines'],
            'quantity' => $request['quantities']
        ];

        $res = Http::post($this->url . '/api/transactions/store', $data);
        return $res;
    }

    public function updateTransaction($id, array $request)
    {
        $data = [
            'token' => bcrypt($request['code']. $this->token),
            // 'token' => Hash::make($request['code'] . $this->token),
            // 'token' => $this->token,
            'external_id' => $request['code'],
            'pic' => $request['pic'],
            'customer' => $request['customer_name'],
            'doctor' => $request['doctor_name'],
            'created_at' => $request['created_at'],
            'recipe_source' => 'clinic',
            'medicine' => $request['medicines'],
            'quantity' => $request['quantities']
        ];

        $res = Http::put($this->url . '/api/transactions/' . $id . '/update', $data);
        return $res;
    }

    public function deleteTransaction($id, array $request)
    {
        $data = [
            'token' => bcrypt($request['code']. $this->token),
            // 'token' => Hash::make($request['code'] . $this->token),
            // 'token' => $this->token,
        ];

        $res = Http::delete($this->url . '/api/transactions/' . $id . '/destroy', $data);
        return $res;
    }
}
