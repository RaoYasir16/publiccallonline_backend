<?php

namespace App\Http\Controllers\API;

use App\Enums\User\UserTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\User\UpdateRequest;
use App\Services\UserService;
use App\Trait\TransformData;
use App\Transformers\API\UserTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    use TransformData;

    /**
     * @var UserService $service
     */
    private UserService $service;

    /**
     * @param UserService $service
     */
    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    /**
     * User
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $include = [];
        if (UserTypeEnum::CUSTOMER === $user->user_type) {
            $include = ['freelancerRegistrationRequest'];
            $user->load('freelancerRegistrationRequest');
        }

        return $this->returnJsonResponse(
            data: $this->transformModel($user, new UserTransformer(), $include)['data']
        );
    }

    /**
     * Update User Profile
     *
     * @param UpdateRequest $request
     * @return JsonResponse
     */
    public function update(UpdateRequest $request): JsonResponse
    {
        return $this->returnJsonResponse(
            data: $this->transformModel($this->service->updateUser($request->validated(), $request->user()->id), new UserTransformer())['data']
        );
    }
}
