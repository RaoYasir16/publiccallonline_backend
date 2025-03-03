<?php

namespace App\Repositories;

use App\Models\ChatMessageAttachment;

class ChatMessageAttachmentRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(ChatMessageAttachment $model)
    {
        parent::__construct($model);
    }
}
