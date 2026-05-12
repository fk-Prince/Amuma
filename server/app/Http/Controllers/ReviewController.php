<?php

namespace App\Http\Controllers;

use App\Service\ReviewService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    private ReviewService $reviewService;

    public function __construct(ReviewService $reviewService)
    {
        $this->reviewService = $reviewService;
    }

    public function index(Request $request)
    {
        return $this->reviewService->listReview(
            $request->user(), 
            $request->input('per_page', 15)
        );
    }

    public function store(Request $request)
    {
        return $this->reviewService->createReview($request->user(), $request->all());
    }

    public function show(Request $request, string $uuid)
    {
        return $this->reviewService->getReview($request->user(), $uuid);
    }

    public function update(Request $request, string $uuid)
    {
        return $this->reviewService->updateReview($request->user(), $uuid, $request->all());
    }

    public function destroy(Request $request, string $uuid)
    {
        $this->reviewService->deleteReview($request->user(), $uuid);
        return response()->json(['message' => 'Deleted successfully'], 200);
    }
    
    public function restore(Request $request, string $uuid)
    {
        return $this->reviewService->restoreReview($request->user(), $uuid);
    }
}