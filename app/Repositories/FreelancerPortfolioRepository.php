<?php

namespace App\Repositories;

use App\Models\FreelancerPortfolio;

class FreelancerPortfolioRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(FreelancerPortfolio $model)
    {
        parent::__construct($model);
    }
}
