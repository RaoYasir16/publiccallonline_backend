<?php

namespace App\Transformers\API;

use App\Trait\TransformData;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use League\Fractal\TransformerAbstract;

class FreelancerTransformer extends TransformerAbstract
{
    use TransformData;

    /**
     * A Fractal transformer.
     *
     * @param Model $model
     * @return array
     */
    public function transform(Model $model): array
    {
        return [
            'id' => (int)$model->id,
            'name' => (string)$model->name,
            'phone' => (string)$model->phone,
            'email' => (string)$model->email,
            'image' => (string)$model->profile_picture_url,
            'about' => (string)$model->freelancerDetail?->about,
            'category' => (string)$model->freelancerDetail?->category?->name,
            'country' => (string)$model->country?->name,
            'city' => (string)$model->city?->name,
            'member_since' => (string)$model->freelancerDetail?->created_at ? Carbon::parse($model->freelancerDetail?->created_at)->format("Y") : "N/A",
            // Location
            'longitude' => (float)($model->location ? $model->location->longitude : $model->city->longitude),
            'latitude' => (float)($model->location ? $model->location->latitude : $model->city->latitude),
            // Current Stats
            'current_status' => (string)$model->freelancer_current_status ?? 'active',
            // Stats
            'average_rating' => (float)$model->reviews->avg('rating'),
            'total_jobs' => (int)$model->freelancerBookings->count(),
            // details
            'portfolio' => (array)$this->transformCollection($model->portfolio, FreelancerPortfolioTransformer::class)['data'],
            'reviews' => (array)$this->transformCollection($model->reviews->sortByDesc('id')->take(3), ReviewTransformer::class)['data'],
        ];
    }
}
