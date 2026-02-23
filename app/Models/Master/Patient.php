<?php

namespace App\Models\Master;

use App\Models\Transaction\MedicalCheckup;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected $table = 'pasien';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nik',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'no_telepon',
        'alamat',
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
            $lastIdNumber = (int) str_replace('PS-', '', $lastId->id);
            $nextNumber = $lastIdNumber + 1;
        }

        return 'PS-' .  $nextNumber;
    }

    public function rekamMedis(): HasMany
    {
        return $this->hasMany(MedicalCheckup::class, 'id_pasien');
    }
}
