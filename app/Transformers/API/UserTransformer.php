<?php

namespace App\Transformers\API;

use App\Enums\Freelancer\RequestStatusEnum;
use Illuminate\Database\Eloquent\Model;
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
            'fcm_token' => (string)$model->fcm_token,
            'freelancer_request_status' => '',
            'about' => '',
            'category_id' => -1,
        ];

        if ($model->relationLoaded('freelancerRegistrationRequest')) {
            $freelancerRequest = $model->freelancerRegistrationRequest;
            if ($freelancerRequest) {
                $data['about'] = $freelancerRequest->data['about'] ?? null;
                $data['category_id'] = $freelancerRequest->data['category_id'] ?? null;
                $data['freelancer_request_status'] = $freelancerRequest->status->value;
            }
        }

        if ($model->relationLoaded('location')) {
            $location = $model->location;
            if ($location) {
                $data['location'] = [
                    'longitude' => $location->longitude,
                    'latitude' => $location->latitude,
                ];
            }
        }

        if ($model->relationLoaded('freelancerDetail')) {
            $freelancerDetail = $model->freelancerDetail;
            if ($freelancerDetail) {
                $data['about'] = $freelancerDetail->about;
                $data['category_id'] = $freelancerDetail->category_id;
                $data['freelancer_request_status'] = RequestStatusEnum::APPROVED->value;
            }
        }

        return $data;
    }

}
