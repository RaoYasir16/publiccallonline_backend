<?php

namespace App\Services;

use App\Repositories\ChatMessageRepository;

class ChatMessageService extends BaseService
{
    /**
     * Constructor
     *
     * @param ChatMessageRepository $baseRepository
     */
    public function __construct(ChatMessageRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
