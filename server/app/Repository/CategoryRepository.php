<?php

namespace App\Repository;

use App\Models\Category;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class CategoryRepository
{

    private Category $model;
    public function __construct(Category $model)
    {
        $this->model = $model;
    }

    public function query()
    {
        return $this->model;
    }
    public function create(array $payload)
    {
        return Category::create($payload);
    }

    public function findByField(string $value, string $field, string $branchId)
    {
        return Category::where('branch_id', $branchId)
            ->where($field, $value)
            ->first();
    }
}
