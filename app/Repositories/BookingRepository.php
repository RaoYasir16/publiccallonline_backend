<?php

namespace App\Repositories;

use App\Models\Booking;

class BookingRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(Booking $model)
    {
        parent::__construct($model);
    }
}
