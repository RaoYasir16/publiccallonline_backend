<?php

namespace App\Transformers\API;

use Illuminate\Database\Eloquent\Model;
use League\Fractal\TransformerAbstract;

class FreelancerRequestTransformer extends TransformerAbstract
{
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
            'user_id' => (int)$model->user_id,
            'about' => $model->data['about'] ?? null,
            'category' => $model->data['category'] ?? null,
            'status' => $model->status->value
        ];
    }
}
