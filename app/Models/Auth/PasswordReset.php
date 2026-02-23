<?php

namespace App\Models\Auth;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordReset extends Model
{
    use HasFactory;

    protected $table = 'auth.password_resets';

    public $timestamps = false;

    protected $fillable = [
        'email',
        'token'
    ];
}
