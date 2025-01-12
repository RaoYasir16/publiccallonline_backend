<?php

namespace App\Services;

use App\Repositories\FreelancerRequestRepository;

class FreelancerRequestService extends BaseService
{
    /**
     * Constructor
     *
     * @param FreelancerRequestRepository $baseRepository
     */
    public function __construct(FreelancerRequestRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
