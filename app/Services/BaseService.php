<?php

namespace App\Services;

use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseService
{
    /** @var \App\Repositories\BaseRepository */
    protected $repository;

    public function __construct(BaseRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(array $filters = [], array $relations = []): Collection
    {
        return $this->repository->all($filters, $relations);
    }

    public function getPaginated(int $perPage = 15, array $relations = [], array $filters = []): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage, $relations, $filters);
    }

    public function create(array $data): Model
    {
        return $this->repository->create($data);
    }

    public function getById(string|int $id, array $relations = []): ?Model
    {
        return $this->repository->find($id, $relations);
    }

    public function update(string|int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    public function delete(string|int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function updateOrCreate(array $attributes, array $values): Model
    {
        return $this->repository->updateOrCreate($attributes, $values);
    }
}
