<?php

namespace App\Http\Controllers\API\Chat;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Chat\StoreChatRequest;
use App\Services\ChatService;
use App\Trait\TransformData;
use App\Transformers\API\ChatTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    use TransformData;

    /**
     * @var ChatService $chatService
     */
    protected ChatService $chatService;

    /**
     * ChatController constructor.
     *
     * @param ChatService $chatService
     */
    public function __construct(ChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    /**
     * Chat List
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $userId = Auth::id();
        $chats = $this->chatService->getUserChats($userId);

        return $this->returnJsonResponse(data: $this->transformCollection($chats, new ChatTransformer())['data'], onlyData: true);
    }

    /**
     * Create new Chat
     *
     * @param StoreChatRequest $request
     * @return JsonResponse
     */
    public function store(StoreChatRequest $request): JsonResponse
    {
        $payload = [
            'user_one' => Auth::id(),
            'user_two' => $request->validated()['user_id']
        ];
        $chat = $this->chatService->findOrCreateChat($payload);

        return $this->returnJsonResponse(data: $this->transformModel($chat, new ChatTransformer())['data'], onlyData: true);
    }

    /**
     * Show Chat
     *
     * @param int $chatId
     * @return JsonResponse
     */
    public function show(int $chatId): JsonResponse
    {
        $userId = Auth::id();
        $chat = $this->chatService->repository->model->query()
            ->where(function ($query) use ($userId): void {
                $query->where('user_one', $userId)
                    ->orWhere('user_two', $userId);
            })
            ->findOrFail($chatId);

        return $this->returnJsonResponse(data: $this->transformModel($chat, new ChatTransformer())['data'], onlyData: true);
    }


    /**
     * Delete Chat
     *
     * @param int $chatId
     * @return JsonResponse
     */
    public function destroy(int $chatId): JsonResponse
    {
        $userId = Auth::id();
        $chat = $this->chatService->repository->model->query()
            ->where('id', $chatId)
            ->where(function ($query) use ($userId): void {
                $query->where('user_one', $userId)
                    ->orWhere('user_two', $userId);
            })
            ->first();
        if ($chat) {
            $chat->delete();
        }
        return $this->returnJsonResponse("Chat Deleted Successfully");
    }
}
