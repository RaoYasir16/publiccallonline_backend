<?php

namespace App\Http\Controllers\API;

use App\Enums\User\UserStatus;
use App\Enums\User\UserTypeEnum;
use App\Http\Controllers\Controller;
use App\Services\UserService;
use App\Trait\TransformData;
use App\Transformers\API\FreelancerTransformer;
use Illuminate\Http\JsonResponse;

class FreelancerController extends Controller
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
     * Freelancers List
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->returnJsonResponse(
            data: $this->transformCollection($this->service->allWhere([
                ['user_type', '=', UserTypeEnum::FREELANCER->value],
                ['status', '=', UserStatus::ACTIVE->value]
            ], ['location', 'freelancerDetail.category', 'portfolio']), new FreelancerTransformer())['data'],
            onlyData: true
        );
    }

    /**
     * Freelancer Details
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id = 0): JsonResponse
    {
        $freelancer = $this->service->findOrFail($id, ['portfolio', 'reviews', 'freelancerDetail']);
        return $this->returnJsonResponse(
            data: $this->transformModel($freelancer, new FreelancerTransformer())['data'],
            onlyData: true,
        );
    }
}
