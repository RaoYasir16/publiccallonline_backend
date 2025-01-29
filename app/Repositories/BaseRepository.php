<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\Repositories\IBaseRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class BaseRepository implements IBaseRepository
{
    public Model $model;

    /**
     * Constructor
     */
    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    /**
     * Return all data
     */
    public function all(array $relations = []): Collection
    {
        return $this->model->query()->with($relations)->get();
    }

    /**
     * Return all the data in descending order
     */
    public function latest(array $relations = [], int $limit = 0): Collection
    {
        $query = $this->model->query()->with($relations)->latest();

        if ($limit > 0) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Create new record
     */
    public function create(array $data): Model
    {
        return $this->model->query()->create($data);
    }

    /**
     * Find record based on primary key
     */
    public function findOrFail(int $id, array $relations = []): Model
    {
        return $this->model->query()->with($relations)->findOrFail($id);
    }

    /**
     * Find all records matching conditions
     */
    public function allWhere(array $conditions, array $relations = [], int $limit = 0): Collection
    {
        $query = $this->model->query()->with($relations)->where($conditions);

        if ($limit > 0) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Find all records matching conditions
     */
    public function allWhereIn(string $column, array $values, array $relations = [], int $limit = 0): Collection
    {
        $query = $this->model->query()->with($relations)->whereIn($column, $values);

        if ($limit > 0) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Find first record matching conditions
     */
    public function firstWhere(array $conditions, array $relations = []): ?Model
    {
        return $this->model->query()->where($relations)->where($conditions)->first();
    }

    /**
     * Update record
     */
    public function update(int $id, array $data): ?Model
    {
        $model = $this->model->query()->findOrFail($id);
        $model->update($data);

        return $model;
    }

    /**
     * Update record based on conditions
     */
    public function updateWhere(array $conditions, array $data): int
    {
        return $this->model->query()->where($conditions)->update($data);
    }

    /**
     * Update or Create a record
     */
    public function updateOrCreate(array $conditions, array $data): Model
    {
        return $this->model->query()->updateOrCreate($conditions, $data);
    }

    /**
     * Delete record
     */
    public function delete(int $id): bool
    {
        return $this->model->query()->findOrFail($id)->delete();
    }

    /**
     * Get All Records paginated
     */
    public function paginate(int $paginate, array $conditions, array $relations = [], $page = null): LengthAwarePaginator
    {
        return $this->model->query()->with($relations)->where($conditions)->latest()->paginate($paginate, ['*'], 'page', $page);
    }

    /**
     * Return all records order by based on conditions
     */
    public function orderBy(string $column, string $order, array $conditions = [], int $limit = 0, array $relations = []): Collection|array
    {
        $query = $this->model->query()->with($relations)->orderBy($column, $order);

        if ($limit > 0) {
            $query->limit($limit);
        }

        if ($conditions) {
            $query->where($conditions);
        }

        return $query->get();
    }
}
