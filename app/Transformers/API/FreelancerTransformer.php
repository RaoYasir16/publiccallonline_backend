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
            'about' => $model->freelancerDetail?->about,
            'category' => $model->freelancerDetail?->category?->name,
            'country' => $model->country?->name,
            'city' => $model->city?->name,
            'member_since' => $model->freelancerDetail?->created_at ? Carbon::parse($model->freelancerDetail?->created_at)->format("Y") : "N/A",
            // Location
            'longitude' => (double)($model->location ? $model->location->longitude : $model->city->longitude),
            'latitude' => (double)($model->location ? $model->location->latitude : $model->city->latitude),
            // Current Stats
            'current_status' => $model->freelancer_current_status ?? 'active',
            // Stats
            'average_rating' => 2,
            'total_jobs' => 10,
            'portfolio' => $this->transformCollection($model->portfolio, FreelancerPortfolioTransformer::class)['data'],
            'reviews' => [
                [
                    'id' => 1,
                    'comment' => "This is comment 1",
                    'stars' => 4,
                    'user_id' => 21,
                    'user_name' => "John Doe",
                    'freelancer_id' => 35,
                    'freelancer_name' => $model->name,
                    'created_at' => "31-01-2025"
                ],
                [
                    'id' => 2,
                    'comment' => "This is comment 1",
                    'stars' => 3,
                    'user_id' => 17,
                    'user_name' => "John Doe",
                    'freelancer_id' => 35,
                    'freelancer_name' => $model->name,
                    'created_at' => "31-01-2025"
                ]
            ],
        ];
    }
}
