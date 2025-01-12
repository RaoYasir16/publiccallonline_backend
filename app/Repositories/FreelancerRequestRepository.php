<?php

namespace App\Repositories;

use App\Models\FreelancerRequest;

class FreelancerRequestRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(FreelancerRequest $model)
    {
        parent::__construct($model);
    }
}
