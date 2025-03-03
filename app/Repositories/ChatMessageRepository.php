<?php

namespace App\Repositories;

use App\Models\ChatMessage;

class ChatMessageRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(ChatMessage $model)
    {
        parent::__construct($model);
    }
}
