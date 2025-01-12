<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Freelancer\UpdateRequest;
use App\Services\FreelancerRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FreelancerRequestController extends Controller
{
    /**
     * @var FreelancerRequestService $request
     */
    private FreelancerRequestService $service;

    /**
     * @param FreelancerRequestService $service
     */
    public function __construct(FreelancerRequestService $service)
    {

        $this->service = $service;
    }

    /**
     * Freelancer Request
     *
     * @param UpdateRequest $request
     * @return JsonResponse
     */
    public function index(UpdateRequest $request): JsonResponse
    {
        $this->service->createRequest($request->validated(), Auth::id());

        return $this->returnJsonResponse('Request successfully submitted for review');
    }
}
