<?php

namespace App\Models\Transaction;

use App\Models\Auth\User;
use App\Models\Master\Patient;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MedicalCheckup extends Model
{
    use HasFactory;

    protected $table = 'rekam_medis';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id_pegawai',
        'id_pasien',
        'keluhan',
        'konsumsi_obat_saat_ini',
        'alergi_obat',
        'riwayat_penyakit_dahulu',
        'kesadaran',
        'tekanan_darah',
        'nadi',
        'pernafasan',
        'suhu',
        'saturasi',
        'fisik',
        'assesment',
        'plan'
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = self::generateUniqueId();
            $model->tanggal_pemeriksaan = now();
        });
    }

    private static function generateUniqueId()
    {
        $lastId = self::orderBy('id', 'desc')->first();
        $nextNumber = 1;

        if ($lastId) {
            $lastIdNumber = (int) str_replace('RK-', '', $lastId->id);
            $nextNumber = $lastIdNumber + 1;
        }

        return 'RK-' .  $nextNumber;
    }

    public function pegawai(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'id_pegawai');
    }

    public function pasien(): HasOne
    {
        return $this->hasOne(Patient::class, 'id', 'id_pasien');
    }

    public function tindakan(): HasMany
    {
        return $this->hasMany(TreatmentMedicalCheckup::class, 'id_rekam_medis');
    }

    public function obat(): HasMany
    {
        return $this->HasMany(MedicineMedicalCheckup::class, 'id_rekam_medis');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Payment::class, 'id', 'id_rekam_medis');
    }
}
