<?php

namespace App\Enums;

enum RoleType: string
{
    case PETUGAS_ADMINISTRASI = 'Petugas Administrasi';
    case DOKTER = 'Dokter';
    case MANAJER = 'Manajer';

    public static function formatted($value): string
    {
        return match ($value) {
            self::PETUGAS_ADMINISTRASI => 'Petugas Administrasi',
            self::DOKTER => 'Dokter',
            self::MANAJER => 'Manajer',
            default => 'Admin',
        };
    }
}
