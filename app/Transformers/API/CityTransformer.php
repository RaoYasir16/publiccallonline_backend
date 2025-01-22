<?php

namespace App\Transformers\API;

use Illuminate\Database\Eloquent\Model;
use League\Fractal\TransformerAbstract;

class CityTransformer extends TransformerAbstract
{
    public function transform(Model $model): array
    {
        return [
            'id' => $model->id,
            'country_id' => $model->country_id,
            'name' => $model->name,
        ];
    }
}
