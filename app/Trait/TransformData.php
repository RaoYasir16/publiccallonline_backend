<?php

namespace App\Trait;

use Illuminate\Database\Eloquent\Model;
use League\Fractal\Pagination\IlluminatePaginatorAdapter;
use Spatie\Fractalistic\Fractal;

trait TransformData
{
    /**
     * Transform Single Item
     *
     * @param Model $model
     * @param $transformer
     * @return array|null
     */
    private function transformModel(Model $model, $transformer, $include = []): ?array
    {
        return Fractal::create()->item($model)->transformWith($transformer)->parseIncludes($include)->toArray();
    }

    /**
     * Transform collection
     *
     * @param $collection
     * @param $transformer
     * @return array|null
     */
    private function transformCollection($collection, $transformer): ?array
    {
        return Fractal::create()->collection($collection)->transformWith($transformer)->toArray();
    }

    /**
     * Transform collection
     *
     * @param $paginator
     * @param $transformer
     * @return array|null
     */
    private function transformPaginatedCollection($paginator, $transformer): ?array
    {
        $collection = $paginator->getCollection();
        return Fractal::create()->collection($collection, $transformer)
            ->paginateWith(new IlluminatePaginatorAdapter($paginator))
            ->toArray();
    }
}
