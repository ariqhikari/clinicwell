<?php

namespace App\Enums;

enum BookingStatus:string
{
    case BOOKING = 'booking';
    case DIRECT = 'direct';
    case CANCEL = 'cancel';
    case COMPLETED = 'completed';
}
