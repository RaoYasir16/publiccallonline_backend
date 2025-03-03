<?php

namespace App\Enums\Chat;

enum MessageEnum: string
{
    case SENT = 'sent';
    case DELIVERED = 'delivered';
    case SEEN = 'seen';
}
