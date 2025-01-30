<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Freelancer\Portfolio\CreateRequest;
use App\Http\Requests\API\Freelancer\Portfolio\DeleteRequest;
use App\Services\FreelancerPortfolioService;
use App\Trait\TransformData;
use App\Transformers\API\FreelancerPortfolioTransformer;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class FreelancerPortfolioController extends Controller
{
    use TransformData;

    /**
     * @var FreelancerPortfolioService $request
     */
    private FreelancerPortfolioService $service;

    /**
     * @param FreelancerPortfolioService $service
     */
    public function __construct(FreelancerPortfolioService $service)
    {
        $this->service = $service;
    }

    /**
     * Portfolio List
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $portfolio = $this->service->orderBy('created_at', 'desc', [['freelancer_id', '=', Auth::id()]]);

        return $this->returnJsonResponse(
            data: $this->transformCollection($portfolio, FreelancerPortfolioTransformer::class)['data'],
            onlyData: true
        );
    }

    /**
     * Add New Portfolio Item
     *
     * @param CreateRequest $request
     * @return JsonResponse
     */
    public function store(CreateRequest $request): JsonResponse
    {
        $this->service->createPortfolio(Auth::id(), $request->validated()['image']);

        return $this->returnJsonResponse(message: 'Portfolio Added Successfully');
    }

    /**
     * Delete Portfolio Item
     *
     * @param DeleteRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function delete(DeleteRequest $request): JsonResponse
    {
        $this->service->deletePortfolio(Auth::id(), $request->validated()['id']);
        return $this->returnJsonResponse('Portfolio Deleted Successfully');
    }
}
