<?php

namespace App\Http\Controllers;

use App\Service\PlanService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PlanController extends Controller
{
    private PlanService $planService;

    public function __construct(PlanService $planService)
    {
        $this->planService = $planService;
    }

    // public function index(Request $request)
    // {
    //     return $this->planService->listPlan(
    //         $request->user(), 
    //         $request->input('per_page', 15)
    //     );
    // }

    // public function store(Request $request)
    // {
    //     return $this->planService->createPlan($request->user(), $request->all());
    // }

    // public function show(Request $request, string $uuid)
    // {
    //     return $this->planService->getPlan($request->user(), $uuid);
    // }

    // public function update(Request $request, string $uuid)
    // {
    //     return $this->planService->updatePlan($request->user(), $uuid, $request->all());
    // }

    // public function destroy(Request $request, string $uuid)
    // {
    //     $this->planService->deletePlan($request->user(), $uuid);
    //     return response()->json(['message' => 'Deleted successfully'], 200);
    // }

    // public function restore(Request $request, string $uuid)
    // {
    //     return $this->planService->restorePlan($request->user(), $uuid);
    // }
}
