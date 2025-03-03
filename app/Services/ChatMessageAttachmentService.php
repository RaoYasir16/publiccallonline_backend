<?php

namespace App\Services;

use App\Repositories\ChatMessageAttachmentRepository;

class ChatMessageAttachmentService extends BaseService
{
    /**
     * Constructor
     *
     * @param ChatMessageAttachmentRepository $baseRepository
     */
    public function __construct(ChatMessageAttachmentRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }
}
