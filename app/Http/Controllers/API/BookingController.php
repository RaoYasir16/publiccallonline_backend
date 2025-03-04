<?php

namespace App\Http\Controllers\API;

use App\Enums\Booking\StatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\Booking\BookingRequest;
use App\Http\Requests\API\Booking\CreateRequest;
use App\Http\Requests\API\Booking\DeleteAttachmentRequest;
use App\Http\Requests\API\Booking\UpdateRequest;
use App\Services\BookingService;
use App\Trait\TransformData;
use App\Transformers\API\BookingTransformer;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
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
     * User's Bookings
     *
     * @param BookingRequest $request
     * @return JsonResponse
     */
    public function index(BookingRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $conditions = [
            ['user_id', '=', Auth::id()],
        ];
        if ('history' === $validatedData['status']) {
            $conditions[] = ['status', '!=', StatusEnum::PENDING->value];
            $conditions[] = ['status', '!=', StatusEnum::CONFIRMED->value];
        } else {
            $conditions[] = ['status', '=', $validatedData['status']];
        }
        $bookings = $this->service->allPaginated(
            $validatedData['limit'] ?? 10,
            $conditions,
            ['user', 'freelancer', 'reviews', 'address'],
            $validatedData['offset'] ?? null
        );

        return $this->returnJsonResponse(
            data: $this->transformCollection($bookings, BookingTransformer::class)['data'] ?? [],
            onlyData: true
        );
    }

    /**
     * Booking Details
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id = 0): JsonResponse
    {
        $booking = $this->service->findOrFail($id, ['user', 'freelancer', 'reviews', 'address']);
        return $this->returnJsonResponse(
            data: $this->transformModel($booking, BookingTransformer::class)['data'] ?? [],
            onlyData: true
        );
    }


    /**
     * Create New Booking
     *
     * @param CreateRequest $request
     * @return JsonResponse
     */
    public function create(CreateRequest $request): JsonResponse
    {
        $booking = $this->service->createBooking($request->validated(), Auth::id());
        $booking->load('address');
        return $this->returnJsonResponse(
            data: $this->transformModel($booking, BookingTransformer::class)['data'] ?? [],
            onlyData: true
        );
    }

    /**
     * Delete Attachment
     *
     * @param DeleteAttachmentRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function deleteAttachment(DeleteAttachmentRequest $request): JsonResponse
    {
        $validatedData = $request->validated();
        $this->service->deleteAttachment($validatedData['booking_id'], Auth::id(), $validatedData['attachment_name']);
        return $this->returnJsonResponse(message: "Attachment Removed successfully");
    }

    /**
     * Update Appointment
     *
     * @param UpdateRequest $request
     * @return JsonResponse
     * @throws Exception
     */
    public function update(UpdateRequest $request): JsonResponse
    {
        return $this->returnJsonResponse(
            data: $this->transformModel(
                $this->service->updateBooking(Auth::id(), $request->validated()),
                BookingTransformer::class
            )['data'] ?? [],
            onlyData: true,
        );
    }
}
