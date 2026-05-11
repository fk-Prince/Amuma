<?php

namespace App\Http\Controllers;

use App\Service\OrganizationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class OrganizationController extends Controller
{
    private OrganizationService $organizationService;

    public function __construct(OrganizationService $organizationService)
    {
        $this->organizationService = $organizationService;
    }

    public function index(Request $request)
    {
        return $this->organizationService->listOrganization(
            $request->user(), 
            $request->input('per_page', 15)
        );
    }

    public function store(Request $request)
    {
        return $this->organizationService->createOrganization($request->user(), $request->all());
    }

    public function show(Request $request, string $uuid)
    {
        return $this->organizationService->getOrganization($request->user(), $uuid);
    }

    public function update(Request $request, string $uuid)
    {
        return $this->organizationService->updateOrganization($request->user(), $uuid, $request->all());
    }

    public function destroy(Request $request, string $uuid)
    {
        $this->organizationService->deleteOrganization($request->user(), $uuid);
        return response()->json(['message' => 'Deleted successfully'], 200);
    }
    
    public function restore(Request $request, string $uuid)
    {
        return $this->organizationService->restoreOrganization($request->user(), $uuid);
    }
}