<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\User\LocationUpdateRequest;
use App\Services\UserLocationService;
use App\Trait\TransformData;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class UserLocationController extends Controller
{
    use TransformData;

    /**
     * @var UserLocationService $service
     */
    private UserLocationService $service;

    /**
     * @param UserLocationService $service
     */
    public function __construct(UserLocationService $service)
    {
        $this->service = $service;
    }

    /**
     * Update User Location
     *
     * @param LocationUpdateRequest $request
     * @return JsonResponse
     */
    public function update(LocationUpdateRequest $request): JsonResponse
    {
        $this->service->updateOrCreate(['user_id' => Auth::id()], $request->validated());

        return $this->returnJsonResponse("Location Updated Successfully");
    }
}
