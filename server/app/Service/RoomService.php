<?php

namespace App\Service;

use App\Repository\RoomRepository;
use App\Http\Resources\RoomResource;
use App\Models\Branch;
use App\Models\User;
use App\Repository\BranchRepository;

class RoomService
{
    private RoomRepository $roomRepository;
    private BranchRepository $branchRepository;

    public function __construct(RoomRepository $roomRepository, BranchRepository $branchRepository)
    {
        $this->branchRepository = $branchRepository;
        $this->roomRepository = $roomRepository;
    }

    public function createRoom(User $actor, array $payload)
    {
        $branch = $this->branchRepository->findByField($payload['branch_uuid'], 'branch_uuid');

        if (! $branch) {
            return response()->json([
                'status' => false,
                'message' => __('Branch does not exist.')
            ], 404);
        }

        if (! $branch->hasFacilitySubscription()) {
            return response()->json([
                'status' => false,
                'message' => __('No active facility subscription.')
            ], 403);
        }

        $existingRoom = $this->roomRepository->query()
            ->where('branch_id', $branch->branch_id)
            ->where('room_no', $payload['room_no'])
            ->first();

        if ($existingRoom) {
            return response()->json([
                'status' => false,
                'message' => __('Room number already exists in this branch.')
            ], 409);
        }

        $payload['branch_id'] = $branch->branch_id;

        $model = $this->roomRepository->create($payload);

        if (! $model) {
            return response()->json([
                'status' => false,
                'message' => __('Failed to create room.')
            ], 500);
        }

        return response()->json([
            'data' => new RoomResource($model),
            'message' => __('Successfully created a room.'),
            'status' => true,
        ], 201);
    }
}
