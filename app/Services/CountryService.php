<?php

namespace App\Services;

use App\Repositories\CountryRepository;

class CountryService extends BaseService
{
    /**
     * Constructor
     *
     * @param CountryRepository $baseRepository
     */
    public function __construct(CountryRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
