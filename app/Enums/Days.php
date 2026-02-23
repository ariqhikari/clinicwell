<?php

namespace App\Enums;

enum Days:int
{
    case SUNDAY = 0;
    case MONDAY = 1;
    case TUESDAY = 2;
    case WEDNESDAY = 3;
    case THURSDAY = 4;
    case FRIDAY = 5;
    case SATURDAY = 6;

    public function formatted(): string
    {
        return match($this) {
            Days::SUNDAY => 'minggu',
            Days::MONDAY => 'senin',
            Days::TUESDAY => 'selasa',
            Days::WEDNESDAY => 'rabu',
            Days::THURSDAY => 'kamis',
            Days::FRIDAY => 'jumat',
            Days::SATURDAY => 'sabtu',
        };
    }

    public static function DayNameToInt(string $day): self
    {
        switch ($day) {
            case 'Senin':
                return Days::MONDAY;
            case 'Selasa':
                return Days::TUESDAY;
            case 'Rabu':
                return Days::WEDNESDAY;
            case 'Kamis':
                return Days::THURSDAY;
            case 'Jumat':
                return Days::FRIDAY;
            case 'Sabtu':
                return Days::SATURDAY;
            default:
                return Days::SUNDAY;
        }
    }
}
