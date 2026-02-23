<?php

namespace App\Models\Auth;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Master\ScheduleDoctor;
use App\Models\Transaction\MedicalCheckup;
use App\Models\Transaction\Payment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'pegawai';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'email',
        'sip',
        'str',
        'no_telepon',
        'alamat',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected $appends = [
        'picture_url'
    ];

    /**
     * Get the URL to the user's profile photo.
     */
    public function getPictureUrlAttribute(): string
    {
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama) . '&color=1d4ed8&background=dbeafe';
    }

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
            $lastIdNumber = (int) str_replace('PG-', '', $lastId->id);
            $nextNumber = $lastIdNumber + 1;
        }

        return 'PG-' .  $nextNumber;
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(ScheduleDoctor::class, 'id_pegawai', 'id');
    }

    public function rekamMedis(): HasMany
    {
        return $this->hasMany(MedicalCheckup::class, 'id_pegawai');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Payment::class, 'id_pegawai');
    }
}
