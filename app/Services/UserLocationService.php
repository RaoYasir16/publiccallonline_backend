<?php

namespace App\Services;

use App\Repositories\UserLocationRepository;

class UserLocationService extends BaseService
{
    /**
     * Constructor
     *
     * @param UserLocationRepository $baseRepository
     */
    public function __construct(UserLocationRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
