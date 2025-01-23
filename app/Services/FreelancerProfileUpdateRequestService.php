<?php

namespace App\Services;

use App\Repositories\FreelancerProfileUpdateRequestRepository;

class FreelancerProfileUpdateRequestService extends BaseService
{
    /**
     * Constructor
     *
     * @param FreelancerProfileUpdateRequestRepository $baseRepository
     */
    public function __construct(FreelancerProfileUpdateRequestRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
