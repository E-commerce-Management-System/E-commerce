<?php

namespace App\Repositories\Contracts;

interface RepositoryInterface
{
    public function all(array $columns = ['*'], array $relations = []);

    public function paginate(int $perPage = 15, array $columns = ['*'], array $relations = []);

    public function find(int $id, array $columns = ['*'], array $relations = []);

    public function findBy(string $field, mixed $value, array $columns = ['*']);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id);

    public function trashed(array $columns = ['*']);

    public function restore(int $id);

    public function forceDelete(int $id);
}