<?php

namespace App\Repositories;

use App\Models\FreelancerCategory;

class FreelancerCategoryRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(FreelancerCategory $model)
    {
        parent::__construct($model);
    }
}
