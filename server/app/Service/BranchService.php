<?php

namespace App\Service;

use App\Repository\BranchRepository;
use App\Models\Branch;

class BranchService
{
    private BranchRepository $branchRepository;

    public function __construct(BranchRepository $branchRepository)
    {
        $this->branchRepository = $branchRepository;
    }

    public function createBranch(array $payload)
    {
        return Branch::create($payload);
    }
}
