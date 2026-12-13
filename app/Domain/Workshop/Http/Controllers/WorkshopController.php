<?php

namespace App\Domain\Workshop\Http\Controllers;

use App\Domain\Workshop\Actions\CreateWorkshop;
use App\Domain\Workshop\Actions\DeleteWorkshop;
use App\Domain\Workshop\Actions\ListWorkshops;
use App\Domain\Workshop\Actions\UpdateWorkshop;
use App\Domain\Workshop\Http\Requests\StoreWorkshopRequest;
use App\Domain\Workshop\Http\Requests\UpdateWorkshopRequest;
use App\Domain\Workshop\Models\Workshop;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class WorkshopController extends Controller
{
    /**
     * List Workshops
     */
    public function index(ListWorkshops $listWorkshops): JsonResponse
    {
        return response()->json($listWorkshops->handle());
    }

    /**
     * Stores a Workshop
     */
    public function store(StoreWorkshopRequest $request, CreateWorkshop $createWorkshop): JsonResponse
    {
        return response()->json(
            $createWorkshop->handle($request->validated()),
            Response::HTTP_CREATED,
        );
    }

    /**
     * Show a specified Workshop
     */
    public function show(Workshop $workshop): JsonResponse
    {
        return response()->json($workshop);
    }

    /**
     * Updates the specified Workshop
     */
    public function update(
        UpdateWorkshopRequest $request,
        Workshop $workshop,
        UpdateWorkshop $updateWorkshop,
    ): JsonResponse {
        return response()->json(
            $updateWorkshop->handle($workshop, $request->validated()),
        );
    }

    /**
     * Destroy the specified Workshop
     */
    public function destroy(Workshop $workshop, DeleteWorkshop $deleteWorkshop): Response
    {
        $deleteWorkshop->handle($workshop);

        return response()->noContent();
    }
}
