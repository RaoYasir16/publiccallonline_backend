<?php

namespace App\Transformers\API;

use App\Models\Booking;
use App\Trait\TransformData;
use Illuminate\Support\Facades\Storage;
use League\Fractal\TransformerAbstract;

class BookingTransformer extends TransformerAbstract
{
    use TransformData;

    /**
     * @param Booking $booking
     * @return array
     */
    public function transform(Booking $booking): array
    {
        return [
            'id' => (int)$booking->id,
            'booking_id' => $booking->booking_id,
            'date' => $booking->date,
            'status' => $booking->status,
            'time' => $booking->time,
            'description' => $booking->description,
            'attachments_url' => asset(Storage::disk('public')->url("")),
            'attachments' => $booking->attachments,

            // User Details
            'user_id' => $booking->user_id,
            'user_name' => $booking->user->name,
            'user_image' => (string)$booking->user->profile_picture_url,

            // Freelancer Details
            'freelancer_id' => $booking->freelancer_id,
            'freelancer_view_id' => $booking->freelancer->freelancer_id,
            'freelancer_name' => $booking->freelancer->name,
            'freelancer_image' => (string)$booking->freelancer->profile_picture_url,

            // reviews
            'reviews' => $this->transformCollection($booking->reviews, ReviewTransformer::class)['data']
        ];
    }
}
