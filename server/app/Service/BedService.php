<?php

namespace App\Service;

use App\Repository\BedRepository;
use App\Http\Resources\BedResource;
use App\Models\User;
use App\Repository\BranchRepository;
use App\Repository\RoomRepository;
use Illuminate\Support\Facades\DB;

class BedService
{
    private BedRepository $bedRepository;
    private BranchRepository $branchRepository;
    private RoomRepository $roomRepository;

    public function __construct(BedRepository $bedRepository, BranchRepository $branchRepository, RoomRepository $roomRepository)
    {
        $this->bedRepository = $bedRepository;
        $this->branchRepository = $branchRepository;
        $this->roomRepository =  $roomRepository;
    }

    public function createBed(User $actor, array $payload)
    {
        return DB::transaction(function () use ($payload) {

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

            $room = $this->roomRepository->query()
                ->where('room_id', $payload['room_id'])
                ->lockForUpdate()
                ->first();

            if (! $room) {
                return response()->json([
                    'status' => false,
                    'message' => __('Room does not exist.')
                ], 404);
            }

            $newBedsCount = count($payload['bed_no']);
            $currentBedsCount = $room->beds()->count();
            $availableSlots = $room->capacity - $currentBedsCount;

            if ($newBedsCount > $availableSlots) {
                return response()->json([
                    'status' => false,
                    'message' => __("Room capacity exceeded. Only {$availableSlots} slot(s) left. Cannot add these beds.")
                ], 422);
            }

            $createdBeds = [];

            foreach ($payload['bed_no'] as $bedNo) {
                $createdBeds[] = $this->bedRepository->create([
                    'room_id' => $room->room_id,
                    'bed_no' => $bedNo,
                    'status' => 'usable',
                    'is_occupied' => false,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => __('Beds created successfully.'),
                'data' => $createdBeds,
            ], 201);
        });
    }
}
