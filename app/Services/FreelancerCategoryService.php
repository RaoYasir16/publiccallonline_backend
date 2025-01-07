<?php

namespace App\Services;

use App\Repositories\SystemSettingRepository;

class FreelancerCategoryService extends BaseService
{
    /**
     * Constructor
     *
     * @param SystemSettingRepository $baseRepository
     */
    public function __construct(SystemSettingRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
