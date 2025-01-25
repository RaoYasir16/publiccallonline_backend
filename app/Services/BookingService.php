<?php

namespace App\Services;

use App\Repositories\BookingRepository;

class BookingService extends BaseService
{
    /**
     * Constructor
     *
     * @param BookingRepository $baseRepository
     */
    public function __construct(BookingRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
