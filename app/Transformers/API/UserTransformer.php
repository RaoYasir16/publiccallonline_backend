<?php

namespace App\Transformers\API;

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
        return [
            'id' => (int)$model->id,
            'name' => (string)$model->name,
            'email' => (string)$model->email,
        ];
    }
}
