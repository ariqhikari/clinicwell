<?php

namespace App\Models\Transaction;

use App\Models\Master\Medicine;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MedicineMedicalCheckup extends Model
{
    use HasFactory;

    protected $table = 'rekam_medis_obat';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id_rekam_medis',
        'id_obat',
        'jumlah',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = self::generateUniqueId();
        });
    }

    private static function generateUniqueId()
    {
        $lastId = self::orderBy('id', 'desc')->first();
        $nextNumber = 1;

        if ($lastId) {
            $lastIdNumber = (int) str_replace('PBO-', '', $lastId->id);
            $nextNumber = $lastIdNumber + 1;
        }

        return 'PBO-' .  $nextNumber;
    }


    public function rekamMedis(): HasOne
    {
        return $this->hasOne(MedicalCheckup::class, 'id', 'id_rekam_medis');
    }

    public function obat(): HasOne
    {
        return $this->hasOne(Medicine::class, 'id', 'id_obat');
    }
}
