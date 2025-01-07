<?php

namespace App\Enums\User;

enum UserTypeEnum: string
{
    case CUSTOMER = 'customer';
    case FREELANCER = 'freelancer';
}
