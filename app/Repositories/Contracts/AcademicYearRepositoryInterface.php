<?php

namespace App\Repositories\Contracts;

interface AcademicYearRepositoryInterface
{
    public function paginate(int $perPage = 15, array $relations = [], ?string $search = null, array $searchable = []);
    public function find(int $id, array $relations = []);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id): bool;
}
