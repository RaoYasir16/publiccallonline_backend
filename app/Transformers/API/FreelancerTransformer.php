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
            'about' => $model->freelancerDetail->about,
            'category' => $model->freelancerDetail?->category?->name,
            'country' => $model->country?->name,
            'member_since' => Carbon::parse($model->freelancerDetail->created_at)->format("Y"),
            // Location
            'longitude' => $model->location?->longitude,
            'latitude' => $model->location?->latitude,
            // Current Stats
            'current_status' => $model->freelancer_current_status ?? 'active',
            // Stats
            'average_rating' => 2,
            'total_jobs' => 10,
            'portfolio' => $this->transformCollection($model->portfolio, FreelancerPortfolioTransformer::class)['data'],
        ];
    }
}
