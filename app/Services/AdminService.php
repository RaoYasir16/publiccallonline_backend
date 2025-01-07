<?php

namespace App\Services;

use App\Repositories\AdminRepository;

class AdminService extends BaseService
{

    /**
     * Constructor
     *
     * @param AdminRepository $baseRepository
     */
    public function __construct(AdminRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
