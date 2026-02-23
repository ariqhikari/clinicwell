<?php

namespace App\Models\Master;

use App\Models\Transaction\TreatmentMedicalCheckup;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Treatment extends Model
{
    use HasFactory;

    protected $table = 'tindakan';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'nama',
        'biaya',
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
            $lastIdNumber = (int) str_replace('TD-', '', $lastId->id);
            $nextNumber = $lastIdNumber + 1;
        }

        return 'TD-' .  $nextNumber;
    }

    public function pembayaranTindakan(): HasMany
    {
        return $this->hasMany(TreatmentMedicalCheckup::class, 'id_tindakan');
    }
}
