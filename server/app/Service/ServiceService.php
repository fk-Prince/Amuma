<?php

namespace App\Service;

use App\Repository\ServiceRepository;
use App\Http\Resources\ServiceResource;
use App\Models\User;
use App\Repository\BranchRepository;
use App\Repository\PriceRepository;
use Illuminate\Support\Facades\DB;

class ServiceService
{
    private ServiceRepository $serviceRepository;
    private  PriceService $priceService;
    private  BranchRepository $branchRepository;
    public function __construct(ServiceRepository $serviceRepository, PriceService $priceService, BranchRepository $branchRepository)
    {
        $this->serviceRepository = $serviceRepository;
        $this->priceService = $priceService;
        $this->branchRepository = $branchRepository;
    }

    public function createService(User $actor, array $payload)
    {

        return DB::transaction(function () use ($payload) {

            $created = [];
            $branch = $this->branchRepository->findByField($payload['branch_uuid'], 'branch_uuid');

            if (! $branch) {
                return response()->json([
                    'status' => false,
                    'message' => __('Branch not found.')
                ], 404);
            }

            foreach ($payload['services'] as $item) {

                $price_id = $this->priceService->createPrice(
                    (float) $item['price']
                );
                $created[] = $this->serviceRepository->create([
                    'service_name' => $item['service_name'],
                    'branch_id' => $branch->branch_id,
                    'price_id' => $price_id,
                    'maximum_duration' => $item['maximum_duration'],
                    'type' => $item['type'],
                ]);
            }

            return response()->json([
                'status' => true,
                'message' => __(count($created) . ' services created successfully.'),
                'data' => $created
            ], 201);
        });
    }
}
