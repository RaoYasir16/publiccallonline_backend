<?php

namespace App\Services;

use App\Repositories\CityRepository;

class CityService extends BaseService
{
    /**
     * Constructor
     *
     * @param CityRepository $baseRepository
     */
    public function __construct(CityRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
