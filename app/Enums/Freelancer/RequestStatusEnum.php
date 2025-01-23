<?php

namespace App\Enums\Freelancer;

enum RequestStatusEnum: string
{
    case PENDING = 'pending';
    case NEEDS_MORE_DATA = 'needed_more_data';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';

    /**
     * Return available statuses for Profile Update Requests
     *
     * @return RequestStatusEnum[]
     */
    public static function profileUpdateCases(): array
    {
        return [
            self::PENDING,
            self::APPROVED,
            self::REJECTED,
        ];
    }

    /**
     * Returns Label
     *
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => "Pending",
            self::NEEDS_MORE_DATA => "Needs More Data",
            self::APPROVED => "Approved",
            self::REJECTED => "Rejected",
        };
    }

    /**
     * Color for label
     *
     * @return string
     */
    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'bg-warning',
            self::NEEDS_MORE_DATA => 'bg-primary',
            self::APPROVED => 'bg-success',
            self::REJECTED => 'bg-danger',
        };
    }
}
