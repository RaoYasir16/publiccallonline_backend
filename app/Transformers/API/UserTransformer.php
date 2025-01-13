<?php

namespace App\Transformers\API;

use Illuminate\Database\Eloquent\Model;
use League\Fractal\Resource\Item;
use League\Fractal\TransformerAbstract;

class UserTransformer extends TransformerAbstract
{
    /**
     * List of resources to automatically include
     *
     * @var array
     */
    protected array $availableIncludes = [
        'freelancerRegistrationRequest'
    ];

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
            'user_type' => (string)$model->user_type->value,
            'image' => (string)$model->profile_picture_url,
            'fcm_token' => (string)$model->fcm_token
        ];
    }

    /**
     * Include Freelancer Registration Request
     *
     * @param Model $model
     * @return Item|null
     */
    public function includeFreelancerRegistrationRequest(Model $model): ?Item
    {
        if ($model->relationLoaded('freelancerRegistrationRequest') && $model->freelancerRegistrationRequest) {
            return $this->item($model->freelancerRegistrationRequest, new FreelancerRequestTransformer(), 'req');
        }

        return null;
    }
}
