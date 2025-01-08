<?php

namespace App\Services;

use App\Repositories\FreelancerCategoryRepository;

class FreelancerCategoryService extends BaseService
{
    /**
     * Constructor
     *
     * @param FreelancerCategoryRepository $baseRepository
     */
    public function __construct(FreelancerCategoryRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
