<?php

namespace App\Enums\Freelancer;

enum RequestStatusEnum: string
{
    case PENDING = 'pending';
    case NEEDS_MORE_DATA = 'needed_more_data';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';

    /**
     * Returns Label
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => "Active",
            self::NEEDS_MORE_DATA => "Needs More Data",
            self::APPROVED => "Approved",
            self::REJECTED => "Rejected",
        };
    }
}
