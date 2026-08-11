<?php

namespace App\Services;

use App\Repositories\Contracts\RepositoryInterface;

abstract class BaseService
{
    protected RepositoryInterface $repository;

    public function __construct(RepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function all(array $relations = [])
    {
        return $this->repository->all(['*'], $relations);
    }

    public function paginate(int $perPage = 15, array $relations = [])
    {
        return $this->repository->paginate($perPage, ['*'], $relations);
    }

    public function find(int $id, array $relations = [])
    {
        return $this->repository->find($id, ['*'], $relations);
    }

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id)
    {
        return $this->repository->delete($id);
    }

    public function trashed()
    {
        return $this->repository->trashed();
    }

    public function restore(int $id)
    {
        return $this->repository->restore($id);
    }

    public function forceDelete(int $id)
    {
        return $this->repository->forceDelete($id);
    }
}