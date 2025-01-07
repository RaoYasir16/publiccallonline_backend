<?php

namespace App\Repositories;

use App\Models\FreelancerCategory;

class SystemSettingRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(FreelancerCategory $model)
    {
        parent::__construct($model);
    }
}
