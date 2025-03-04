<?php

namespace App\Transformers\API;

use App\Models\ChatMessage;
use League\Fractal\TransformerAbstract;

class ChatMessageTransformer extends TransformerAbstract
{
    public function transform(ChatMessage $message): array
    {
        return [
            'id' => (int)$message->id,
            'chat_id' => (int)$message->chat_id,
            'sender_id' => (int)$message->sender_id,
            'message' => $message->message,
            'is_read' => (bool)$message->is_read,
            'status' => $message->status,
            'created_at' => $message->created_at->toDateTimeString(),
            'attachment' => $message->attachment, // Optionally, you can transform attachments if needed\n
        ];
    }
}
