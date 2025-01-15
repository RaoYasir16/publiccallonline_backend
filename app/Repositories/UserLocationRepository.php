<?php

namespace App\Repositories;

use App\Models\UserLocation;

class UserLocationRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(UserLocation $model)
    {
        parent::__construct($model);
    }
}
