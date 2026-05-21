<?php

namespace App\Services;

use App\Repositories\Contracts\AcademicYearRepositoryInterface;

class AcademicYearService
{
    public function __construct(protected AcademicYearRepositoryInterface $repo) {}

    public function list(int $perPage = 15, ?string $search = null)
    {
        return $this->repo->paginate($perPage, [], $search, ['name','code','email','student_code','employee_code']);
    }

    public function get(int $id)               { return $this->repo->find($id); }
    public function create(array $data)        { return $this->repo->create($data); }
    public function update(int $id, array $d)  { return $this->repo->update($id, $d); }
    public function delete(int $id): bool      { return $this->repo->delete($id); }
}
