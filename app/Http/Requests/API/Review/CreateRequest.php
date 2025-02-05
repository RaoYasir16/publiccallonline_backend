<?php

namespace App\Http\Requests\API\Review;

use App\Enums\Booking\StatusEnum;
use App\Services\BookingService;
use App\Services\ReviewService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Enum;

class CreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'taker_id' => ['required', 'exists:users,id'],
            'booking_id' => [
                'required',
                'exists:bookings,id',
                function ($attribute, $value, $fail) {
                    $booking = app()->make(BookingService::class)->findOrFail($value);
                    $reviewService = app()->make(ReviewService::class);

                    if (!$booking) {
                        return $fail(__('Invalid booking.'));
                    }

                    if ($booking->status !== StatusEnum::COMPLETED) {
                        return $fail(__('Booking must be completed to give a review/rating.'));
                    }

                    if (!in_array($this->taker_id, [$booking->user_id, $booking->freelancer_id])) {
                        return $fail(__('Invalid taker ID.'));
                    }

                    if ($this->user()->id === $this->taker_id) {
                        return $fail(__('You cannot review yourself.'));
                    }

                    if ($reviewService->firstWhere([
                        ['booking_id', '=', $value],
                        ['giver_id', '=', $this->user()->id]
                    ])) {
                        return $fail(__('You have already submitted a review for this booking.'));
                    }
                }
            ],
        ];
    }
}
