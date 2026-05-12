<?php

namespace App\Service;

use App\Repository\NotificationRepository;
use App\Http\Resources\NotificationResource;
use App\Models\User;

class NotificationService
{
    private NotificationRepository $notificationRepository;

    public function __construct(NotificationRepository $notificationRepository) 
    {
        $this->notificationRepository = $notificationRepository;
    }

    public function createNotification(User $actor, array $payload)
    {
        if (! $actor->hasRole('superadmin')) {
            $payload['company_id'] = $actor->company_id;
        }

        $model = $this->notificationRepository->create($payload);
        return new NotificationResource($model);
    }

    public function listNotification(User $actor, int $perPage = 15)
    {
        $companyId = $actor->hasRole('superadmin') ? null : $actor->company_id;

        $collection = $this->notificationRepository->paginate($perPage, $companyId);
        return NotificationResource::collection($collection);
    }

    /**
     * Helper to ensure the actor owns the record
     */
    private function findScoped(User $actor, string $uuid)
    {
        $model = $this->notificationRepository->findByUuid($uuid);
        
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

    public function getNotification(User $actor, string $uuid)
    {
        $model = $this->findScoped($actor, $uuid);
        return new NotificationResource($model);
    }

    public function updateNotification(User $actor, string $uuid, array $payload)
    {
        $this->findScoped($actor, $uuid);
        
        unset($payload['company_id']); 

        $model = $this->notificationRepository->update($uuid, $payload);
        return new NotificationResource($model);
    }

    public function deleteNotification(User $actor, string $uuid)
    {
        $this->findScoped($actor, $uuid);
        $this->notificationRepository->delete($uuid);
        return true;
    }

    public function restoreNotification(User $actor, string $uuid)
    {
        $model = $this->notificationRepository->restore($uuid);

        if (! $actor->hasRole('superadmin') && $model->company_id !== $actor->company_id) {
            $model->delete(); 
            abort(403, 'Unauthorized');
        }
        
        return new NotificationResource($model);
    }
}