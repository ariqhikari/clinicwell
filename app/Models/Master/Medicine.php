<?php

namespace App\Models\Master;

use App\Models\Transaction\MedicineMedicalCheckup;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    use HasFactory;

    protected $table = 'obat';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nama',
        'harga',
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
            $lastIdNumber = (int) str_replace('OB-', '', $lastId->id);
            $nextNumber = $lastIdNumber + 1;
        }

        return 'OB-' .  $nextNumber;
    }

    public function pembayaranObat(): HasMany
    {
        return $this->hasMany(MedicineMedicalCheckup::class, 'id_obat');
    }
}
