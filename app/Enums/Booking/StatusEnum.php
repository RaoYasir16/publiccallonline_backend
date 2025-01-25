<?php

namespace App\Enums\Booking;

enum StatusEnum: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
    case REJECTED = 'rejected';
    case COMPLETED = 'completed';
}
