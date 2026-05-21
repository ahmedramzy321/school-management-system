<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

abstract class BaseRepository
{
    public function __construct(protected Model $model) {}

    public function query(): Builder { return $this->model->newQuery(); }

    public function all(array $relations = [])
    {
        return $this->query()->with($relations)->latest()->get();
    }

    public function paginate(int $perPage = 15, array $relations = [], ?string $search = null, array $searchable = [])
    {
        $q = $this->query()->with($relations);

        if ($search && $searchable) {
            $q->where(function ($w) use ($searchable, $search) {
                foreach ($searchable as $col) {
                    $w->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        return $q->latest()->paginate($perPage)->withQueryString();
    }

    public function find(int $id, array $relations = []) { return $this->query()->with($relations)->findOrFail($id); }
    public function create(array $data)                 { return $this->model->create($data); }
    public function update(int $id, array $data)        { $m = $this->find($id); $m->update($data); return $m; }
    public function delete(int $id): bool               { return (bool) $this->find($id)->delete(); }
}
