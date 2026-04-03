<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseRepository
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function all(array $filters = [], array $relations = []): Collection
    {
        $query = $this->model->with($relations);

        foreach ($filters as $column => $value) {
            if (is_array($value)) {
                $query->where($value[0], $value[1], $value[2]);
            } else {
                $query->where($column, $value);
            }
        }

        return $query->get();
    }

    public function paginate(int $perPage = 15, array $relations = [], array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->with($relations);

        foreach ($filters as $column => $value) {
            if (is_array($value)) {
                $query->where($value[0], $value[1], $value[2]);
            } else {
                $query->where($column, $value);
            }
        }

        return $query->paginate($perPage);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function find(string|int $id, array $relations = []): ?Model
    {
        return $this->model->with($relations)->find($id);
    }

    public function update(string|int $id, array $data): bool
    {
        $record = $this->find($id);
        if ($record) {
            return $record->update($data);
        }
        return false;
    }

    public function delete(string|int $id): bool
    {
        $record = $this->find($id);
        if ($record) {
            return $record->delete();
        }
        return false;
    }

    public function updateOrCreate(array $attributes, array $values): Model
    {
        return $this->model->updateOrCreate($attributes, $values);
    }
}
