<?php

namespace App\Services;

use App\Repositories\UserAddressRepository;

class UserAddressService extends BaseService
{
    /**
     * Constructor
     *
     * @param UserAddressRepository $baseRepository
     */
    public function __construct(UserAddressRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
