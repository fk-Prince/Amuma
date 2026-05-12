<?php

namespace App\Service;

use App\Repository\ReviewRepository;
use App\Http\Resources\ReviewResource;
use App\Models\User;

class ReviewService
{
    private ReviewRepository $reviewRepository;

    public function __construct(ReviewRepository $reviewRepository) 
    {
        $this->reviewRepository = $reviewRepository;
    }

    public function createReview(User $actor, array $payload)
    {
        if (! $actor->hasRole('superadmin')) {
            $payload['company_id'] = $actor->company_id;
        }

        $model = $this->reviewRepository->create($payload);
        return new ReviewResource($model);
    }

    public function listReview(User $actor, int $perPage = 15)
    {
        $companyId = $actor->hasRole('superadmin') ? null : $actor->company_id;

        $collection = $this->reviewRepository->paginate($perPage, $companyId);
        return ReviewResource::collection($collection);
    }

    /**
     * Helper to ensure the actor owns the record
     */
    private function findScoped(User $actor, string $uuid)
    {
        $model = $this->reviewRepository->findByUuid($uuid);
        
        if (! $model) {
            abort(404, 'Resource not found');
        }

        if (! $actor->hasRole('superadmin')) {
            if ($model->company_id !== $actor->company_id) {
                abort(403, 'Unauthorized access to this resource.');
            }
        }
        return $model;
    }

    public function getReview(User $actor, string $uuid)
    {
        $model = $this->findScoped($actor, $uuid);
        return new ReviewResource($model);
    }

    public function updateReview(User $actor, string $uuid, array $payload)
    {
        $this->findScoped($actor, $uuid);
        
        unset($payload['company_id']); 

        $model = $this->reviewRepository->update($uuid, $payload);
        return new ReviewResource($model);
    }

    public function deleteReview(User $actor, string $uuid)
    {
        $this->findScoped($actor, $uuid);
        $this->reviewRepository->delete($uuid);
        return true;
    }

    public function restoreReview(User $actor, string $uuid)
    {
        $model = $this->reviewRepository->restore($uuid);

        if (! $actor->hasRole('superadmin') && $model->company_id !== $actor->company_id) {
            $model->delete(); 
            abort(403, 'Unauthorized');
        }
        
        return new ReviewResource($model);
    }
}