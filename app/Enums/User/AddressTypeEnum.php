<?php

namespace App\Enums\User;

enum AddressTypeEnum: string
{
    case HOME = 'home';
    case WORK = 'work';
    case OTHER = 'other';
}
