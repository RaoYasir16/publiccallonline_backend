<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Review\CreateRequest;
use App\Services\ReviewService;
use App\Trait\TransformData;
use App\Transformers\API\ReviewTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    use TransformData;

    /**
     * @var ReviewService $service
     */
    private ReviewService $service;

    /**
     * @param ReviewService $service
     */
    public function __construct(ReviewService $service)
    {
        $this->service = $service;
    }

    /**
     * Create Review
     *
     * @param CreateRequest $request
     * @return JsonResponse
     */
    public function store(CreateRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $validatedData['giver_id'] = Auth::id();
        $this->service->create($validatedData);
        return $this->returnJsonResponse();
    }

    /**
     * Booking Reviews
     *
     * @param int $bookingId
     * @return JsonResponse
     */
    public function bookingReviews(int $bookingId = 0): JsonResponse
    {
        $reviews = $this->service->allWhere([['booking_id', '=', $bookingId]], ['giver', 'taker']);

        return $this->returnJsonResponse(
            data: $this->transformCollection($reviews, ReviewTransformer::class)['data'],
            onlyData: true
        );
    }

    /**
     * Freelancer Reviews
     *
     * @param int $freelancerId
     * @return JsonResponse
     */
    public function freelancerReviews(int $freelancerId = 0): JsonResponse
    {
        $reviews = $this->service->allWhere([['taker_id', '=', $freelancerId]], ['giver', 'taker']);

        return $this->returnJsonResponse(
            data: $this->transformCollection($reviews, ReviewTransformer::class)['data'],
            onlyData: true
        );
    }

    /**
     * User Reviews
     *
     * @param int $userId
     * @return JsonResponse
     */
    public function userReviews(int $userId = 0): JsonResponse
    {
        $reviews = $this->service->allWhere([['taker_id', '=', $userId]], ['giver', 'taker']);

        return $this->returnJsonResponse(
            data: $this->transformCollection($reviews, ReviewTransformer::class)['data'],
            onlyData: true
        );
    }
}
