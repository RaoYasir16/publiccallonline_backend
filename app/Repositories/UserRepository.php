<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * Return the total number of users for given role
     * @param string $role
     * @return int
     */
    public function getCount(string $role): int
    {
        return $this->model->query()->role($role)->count();
    }
}
