<?php

namespace App\Repositories;

use App\Models\UserAddress;

class UserAddressRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(UserAddress $model)
    {
        parent::__construct($model);
    }
}
