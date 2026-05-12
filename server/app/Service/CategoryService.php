<?php

namespace App\Service;

use App\Repository\CategoryRepository;
use App\Http\Resources\CategoryResource;
use App\Models\User;
use App\Repository\BranchRepository;
use Illuminate\Support\Facades\Log;

class CategoryService
{
    private CategoryRepository $categoryRepository;
    private BranchRepository $branchRepository;

    public function __construct(CategoryRepository $categoryRepository, BranchRepository $branchRepository)
    {
        $this->categoryRepository = $categoryRepository;
        $this->branchRepository = $branchRepository;
    }

    public function createCategory(User $actor, array $payload)
    {
        // if (! $actor->hasRole('superadmin')) {
        //     $payload['company_id'] = $actor->company_id;
        // }

        $branch = $this->branchRepository->findByField($payload['branch_uuid'], 'branch_uuid');

        if (! $branch) {
            return response()->json([
                'status' => false,
                'message' => __('Branch does not exist.')
            ], 404);
        }

        $exists = $this->categoryRepository->findByField($payload['category_name'], 'category_name', $branch->branch_id);

        if ($exists) {
            return response()->json([
                'status' => false,
                'message' => __('Category name already exists.'),
            ], 422);
        }

        $payload['branch_id'] = $branch->branch_id;
        $data = $this->categoryRepository->create($payload);

        return response()->json([
            'data' =>  $data,
            'status' => true,
            'message' => __('Category created successfully.'),
        ], 201);
    }

    public function updateCategory(User $actor, string $category_id, array $payload)
    {


        $branch = $this->branchRepository->findByField($payload['branch_uuid'], 'branch_uuid');

        if (! $branch) {
            return response()->json([
                'status' => false,
                'message' => __('Branch does not exist.')
            ], 404);
        }
        $exists = $this->categoryRepository->findByField($category_id, 'category_id', $branch->branch_id);

        if (!$exists) {
            return response()->json([
                'status' => false,
                'message' => __('This category dont exists exists.')
            ], 422);
        }

        $category = $this->categoryRepository->findByField($payload['category_name'], 'category_name', $branch->branch_id);
        if ($category) {
            return response()->json([
                'status' => false,
                'message' => __('Category name already exists.')
            ], 404);
        }

        $exists->update([
            'category_name' => $payload['category_name'],
        ]);


        return response()->json([
            'data' => $exists,
            'status' => true,
            'message' => __('Category updated successfully.')
        ], 200);
    }
}
