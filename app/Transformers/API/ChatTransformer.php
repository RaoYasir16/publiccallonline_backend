<?php

namespace App\Transformers\API;

use App\Models\Chat;
use League\Fractal\TransformerAbstract;

class ChatTransformer extends TransformerAbstract
{
    /**
     * @param Chat $chat
     * @return array
     */
    public function transform(Chat $chat): array
    {
        return [
            'id' => (int)$chat->id,
            'user_one' => $chat->userOne ? $chat->userOne->only(['id', 'name', 'phone']) : null,
            'user_two' => $chat->userTwo ? $chat->userTwo->only(['id', 'name', 'phone']) : null,
            'last_message' => optional($chat->messages()->latest()->first())->message, // example\n
            'created_at' => $chat->created_at->toDateTimeString(),
        ];
    }
}
