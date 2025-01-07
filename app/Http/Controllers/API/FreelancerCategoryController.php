<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\FreelancerCategoryService;
use App\Trait\TransformData;
use App\Transformers\API\FreelancerCategoryTransformer;
use App\Transformers\API\UserTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FreelancerCategoryController extends Controller
{
    use TransformData;

    /**
     * @var FreelancerCategoryService $service
     */
    private FreelancerCategoryService $service;

    /**
     * Constructor
     *
     * @param FreelancerCategoryService $service
     */
    public function __construct(FreelancerCategoryService $service)
    {
        $this->service = $service;
    }

    /**
     * Freelancer Categories
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        return $this->returnJsonResponse(
            data: $this->transformCollection($this->service->all(), new FreelancerCategoryTransformer())
        );
    }
}
