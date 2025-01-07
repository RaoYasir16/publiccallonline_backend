<?php

namespace App\Repositories;

use App\Models\Admin;

class AdminRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(Admin $model)
    {
        parent::__construct($model);
    }
}
