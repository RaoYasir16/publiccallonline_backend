<?php

namespace App\Repositories;

use App\Models\FreelancerProfileUpdateRequest;

class FreelancerProfileUpdateRequestRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(FreelancerProfileUpdateRequest $model)
    {
        parent::__construct($model);
    }
}
