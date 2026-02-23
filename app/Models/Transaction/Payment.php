<?php

namespace App\Models\Transaction;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id_pegawai',
        'id_rekam_medis',
        'bpjs',
        'teraphy',
        'total_tindakan',
        'total_obat',
        'total_biaya',
        'uang_dibayar',
        'uang_kembali',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = self::generateUniqueId();
            $model->tanggal_pembayaran = now();
        });
    }

    private static function generateUniqueId()
    {
        $lastId = self::orderBy('id', 'desc')->first();
        $nextNumber = 1;

        if ($lastId) {
            $lastIdNumber = (int) str_replace('PB-', '', $lastId->id);
            $nextNumber = $lastIdNumber + 1;
        }

        return 'PB-' .  $nextNumber;
    }

    public function pegawai(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'id_pegawai');
    }

    public function rekamMedis(): HasOne
    {
        return $this->hasOne(MedicalCheckup::class, 'id', 'id_rekam_medis');
    }
}
