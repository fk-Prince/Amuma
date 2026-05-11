<?php

namespace App\Service;

use App\Repository\OrganizationRepository;
use App\Http\Resources\OrganizationResource;
use App\Models\User;

class OrganizationService
{
    private OrganizationRepository $organizationRepository;

    public function __construct(OrganizationRepository $organizationRepository) 
    {
        $this->organizationRepository = $organizationRepository;
    }

    public function createOrganization(User $actor, array $payload)
    {
        if (! $actor->hasRole('superadmin')) {
            $payload['company_id'] = $actor->company_id;
        }

        $model = $this->organizationRepository->create($payload);
        return new OrganizationResource($model);
    }

    public function listOrganization(User $actor, int $perPage = 15)
    {
        $companyId = $actor->hasRole('superadmin') ? null : $actor->company_id;

        $collection = $this->organizationRepository->paginate($perPage, $companyId);
        return OrganizationResource::collection($collection);
    }

    /**
     * Helper to ensure the actor owns the record
     */
    private function findScoped(User $actor, string $uuid)
    {
        $model = $this->organizationRepository->findByUuid($uuid);
        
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

    public function getOrganization(User $actor, string $uuid)
    {
        $model = $this->findScoped($actor, $uuid);
        return new OrganizationResource($model);
    }

    public function updateOrganization(User $actor, string $uuid, array $payload)
    {
        $this->findScoped($actor, $uuid);
        
        unset($payload['company_id']); 

        $model = $this->organizationRepository->update($uuid, $payload);
        return new OrganizationResource($model);
    }

    public function deleteOrganization(User $actor, string $uuid)
    {
        $this->findScoped($actor, $uuid);
        $this->organizationRepository->delete($uuid);
        return true;
    }

    public function restoreOrganization(User $actor, string $uuid)
    {
        $model = $this->organizationRepository->restore($uuid);

        if (! $actor->hasRole('superadmin') && $model->company_id !== $actor->company_id) {
            $model->delete(); 
            abort(403, 'Unauthorized');
        }
        
        return new OrganizationResource($model);
    }
}