<?php

namespace App\Repositories;

use App\Models\Chat;

class ChatRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(Chat $model)
    {
        parent::__construct($model);
    }
}
