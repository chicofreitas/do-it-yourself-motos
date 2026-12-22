<?php

namespace App\Domain\Workshop\Http\Controllers;

use App\Domain\Workshop\Actions\CreateWorkshopMember;
use App\Domain\Workshop\Actions\DeleteWorkshopMember;
use App\Domain\Workshop\Actions\ListWorkshopMembers;
use App\Domain\Workshop\Actions\UpdateWorkshopMember;
use App\Domain\Workshop\Http\Requests\StoreWorkshopMemberRequest;
use App\Domain\Workshop\Http\Requests\UpdateWorkshopMemberRequest;
use App\Domain\Workshop\Models\Workshop;
use App\Domain\Workshop\Models\WorkshopMember;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class WorkshopMemberController extends Controller
{
    /**
     * List Workshop members
     */
    public function index(Workshop $workshop, ListWorkshopMembers $listWorkshopMembers): JsonResponse
    {
        Gate::authorize('viewMembers', $workshop);
        
        return response()->json($listWorkshopMembers->handle($workshop));
    }

    /**
     * Create a Workshop Member
     */
    public function store(
        StoreWorkshopMemberRequest $request,
        Workshop $workshop,
        CreateWorkshopMember $createWorkshopMember,
    ): JsonResponse {
        return response()->json(
            $createWorkshopMember->handle($workshop, $request->validated()),
            Response::HTTP_CREATED,
        );
    }

    /**
     * Show the specified Workshop Member
     */
    public function show(Workshop $workshop, WorkshopMember $member): JsonResponse
    {
        return response()->json($member);
    }

    /**
     * Update the specified Workshop Member
     */
    public function update(
        UpdateWorkshopMemberRequest $request,
        Workshop $workshop,
        WorkshopMember $member,
        UpdateWorkshopMember $updateWorkshopMember,
    ): JsonResponse {
        return response()->json(
            $updateWorkshopMember->handle($member, $request->validated()),
        );
    }

    /**
     * Destroy the specified workshop member
     */
    public function destroy(
        Workshop $workshop,
        WorkshopMember $member,
        DeleteWorkshopMember $deleteWorkshopMember,
    ): Response {
        $deleteWorkshopMember->handle($member);

        return response()->noContent();
    }
}
