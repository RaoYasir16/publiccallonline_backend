<?php

namespace App\Transformers\API;

use App\Enums\User\UserTypeEnum;
use Illuminate\Database\Eloquent\Model;
use League\Fractal\Resource\Item;
use League\Fractal\TransformerAbstract;

class UserTransformer extends TransformerAbstract
{
    /**
     * A Fractal transformer.
     *
     * @param Model $model
     * @return array
     */
    public function transform(Model $model): array
    {
        $data = [
            'id' => (int)$model->id,
            'name' => (string)$model->name,
            'phone' => (string)$model->phone,
            'email' => (string)$model->email,
            'user_type' => (string)$model->user_type->value,
            'image' => (string)$model->profile_picture_url,
            'fcm_token' => (string)$model->fcm_token
        ];
        if (($model->user_type == UserTypeEnum::CUSTOMER) && $model->relationLoaded('freelancerRegistrationRequest')) {
            $freelancerRequest = $model->freelancerRegistrationRequest;
            $data['about'] = $freelancerRequest->data['about'] ?? null;
            $data['category'] = $freelancerRequest->data['category'] ?? null;
            $data['freelancer_request_status'] = $freelancerRequest->status->value;
        }
        return $data;
    }
}
