<?php

namespace App\Services;

use App\Repositories\ChatRepository;

class ChatService extends BaseService
{
    /**
     * Constructor
     *
     * @param ChatRepository $baseRepository
     */
    public function __construct(ChatRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
