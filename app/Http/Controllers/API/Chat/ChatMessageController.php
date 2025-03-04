<?php

namespace App\Http\Controllers\API\Chat;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ChatMessageController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->returnJsonResponse();
    }

    public function store(): JsonResponse
    {
        return $this->returnJsonResponse();
    }

    public function markAsRead(): JsonResponse
    {
        return $this->returnJsonResponse();
    }
}
