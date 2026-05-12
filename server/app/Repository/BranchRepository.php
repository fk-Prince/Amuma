<?php

namespace App\Repository;

use App\Models\Branch;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class BranchRepository
{
    public function paginate(int $perPage = 15, ?string $companyId = null)
    {
        $query = Branch::latest();

        if ($companyId) {
            $query->where('company_id', $companyId);
        }

        return $query->paginate($perPage);
    }

    public function create(array $payload)
    {
        return Branch::create($payload);
    }

    public function findByUuid(string $uuid)
    {
        return Branch::where('uuid', $uuid)->first();
    }
    public function findByField(string $value, string $field)
    {
        return Branch::where($field,  $value)->first();
    }

    public function update(string $uuid, array $payload)
    {
        $model = $this->findByUuid($uuid);
        if ($model) {
            $model->update($payload);
        }
        return $model;
    }

    public function delete(string $uuid)
    {
        $model = $this->findByUuid($uuid);
        if ($model) {
            return $model->delete();
        }
        return false;
    }

    public function restore(string $uuid)
    {
        $model = Branch::withTrashed()->where('uuid', $uuid)->firstOrFail();
        $model->restore();
        return $model;
    }
}
