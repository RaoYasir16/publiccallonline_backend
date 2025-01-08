<?php

namespace App\Repositories;

use App\Models\FreelancerCategory;
use App\Models\SystemSetting;

class SystemSettingRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(SystemSetting $model)
    {
        parent::__construct($model);
    }
}
