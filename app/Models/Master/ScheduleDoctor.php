<?php

namespace App\Models\Master;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class ScheduleDoctor extends Model
{
    use HasFactory;

    protected $table = 'jadwal_dokter';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id_pegawai',
        'ruangan',
        'hari',
        'waktu_mulai',
        'waktu_selesai',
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
        // $lastId = self::orderBy('id', 'desc')->first();
        // $nextNumber = 1;

        // if ($lastId) {
        //     $lastIdNumber = (int) str_replace('JD-', '', $lastId->id);
        //     $nextNumber = $lastIdNumber + 1;
        // }

        // return 'JD-' .  $nextNumber;
        $uuid = Str::uuid();
        $uuid = substr($uuid, 0, 2);

        return 'JD-' . $uuid;
    }


    public function dokter(): HasOne
    {
        return $this->hasOne(User::class, 'id', 'id_pegawai');
    }
}
