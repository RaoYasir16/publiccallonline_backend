<?php

namespace App\Services;

use App\Repositories\ChatRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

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

    /**
     * Get User's Chats
     *
     * @param $userId
     * @return Collection
     */
    public function getUserChats($userId): Collection
    {
        return $this->repository->getUserChats($userId);
    }

    /**
     * Find Or Create New Chat
     *
     * @param array $payload
     * @return Model
     */
    public function findOrCreateChat(array $payload): Model
    {
        return $this->repository->findOrCreateChat($payload);
    }
}
