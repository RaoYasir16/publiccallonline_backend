<?php

namespace App\Http\Controllers\API;

use App\Enums\Booking\StatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\Freelancer\BookingListRequest;
use App\Services\BookingService;
use App\Trait\TransformData;
use App\Transformers\API\BookingTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class FreelancerBookingController extends Controller
{
    use TransformData;

    /**
     * @var BookingService $service
     */
    private BookingService $service;

    /**
     * @param BookingService $service
     */
    public function __construct(BookingService $service)
    {
        $this->service = $service;
    }

    /**
     * Booking List
     *
     * @param BookingListRequest $request
     * @return JsonResponse
     */
    public function index(BookingListRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $conditions = [
            ['freelancer_id', '=', Auth::id()],
        ];
        if ($validatedData['status'] == 'history') {
            $conditions[] = ['status', 'IN', [
                StatusEnum::CANCELLED->value,
                StatusEnum::REJECTED->value,
                StatusEnum::COMPLETED->value
            ]];

        } else {
            $conditions[] = ['status', '=', $validatedData['status']];
        }

        $bookings = $this->service->allPaginated($validatedData['limit'] ?? 10, $conditions, [], $validatedData['offset'] ?? null);

        return $this->returnJsonResponse(data: $this->transformCollection($bookings, BookingTransformer::class)['data'] ?? [], onlyData: true);
    }
}
