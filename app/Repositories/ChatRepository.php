<?php

namespace App\Repositories;

use App\Models\Chat;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ChatRepository extends BaseRepository
{
    /**
     * Constructor
     */
    public function __construct(Chat $model)
    {
        parent::__construct($model);
    }

    /**
     * Get User's Chats
     *
     * @param $userId
     * @return Collection
     */
    public function getUserChats($userId): Collection
    {
        return $this->model->query()->where('user_one', $userId)->orWhere('user_two', $userId)->with('messages')->get();
    }

    /**
     * Find Or Create new Chat
     *
     * @param array $payload
     * @return Model
     */
    public function findOrCreateChat(array $payload): Model
    {
        $chat = $this->model->query()
            ->where(function ($query) use ($payload): void {
                $query->where('user_one', $payload['user_one'])
                    ->where('user_two', $payload['user_two']);
            })
            ->orWhere(function ($query) use ($payload): void {
                $query->where('user_one', $payload['user_two'])
                    ->where('user_two', $payload['user_one']);
            })
            ->first();

        if ($chat) {
            return $chat;
        }

        return $this->create($payload);
    }
}
