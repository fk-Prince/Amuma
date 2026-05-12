<?php

namespace App\Http\Controllers;

use App\Service\BranchService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class BranchController extends Controller
{
    private BranchService $branchService;

    public function __construct(BranchService $branchService)
    {
        $this->branchService = $branchService;
    }

    // public function index(Request $request)
    // {
    //     return $this->branchService->listBranch(
    //         $request->user(), 
    //         $request->input('per_page', 15)
    //     );
    // }

    // public function store(Request $request)
    // {
    //     return $this->branchService->createBranch($request->user(), $request->all());
    // }

    // public function show(Request $request, string $uuid)
    // {
    //     return $this->branchService->getBranch($request->user(), $uuid);
    // }

    // public function update(Request $request, string $uuid)
    // {
    //     return $this->branchService->updateBranch($request->user(), $uuid, $request->all());
    // }

    // public function destroy(Request $request, string $uuid)
    // {
    //     $this->branchService->deleteBranch($request->user(), $uuid);
    //     return response()->json(['message' => 'Deleted successfully'], 200);
    // }

    // public function restore(Request $request, string $uuid)
    // {
    //     return $this->branchService->restoreBranch($request->user(), $uuid);
    // }
}
