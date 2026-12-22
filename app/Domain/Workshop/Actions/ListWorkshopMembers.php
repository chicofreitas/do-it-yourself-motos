<?php

namespace App\Domain\Workshop\Actions;

use App\Domain\Workshop\Models\Workshop;
use App\Domain\Workshop\Models\WorkshopMember;
use Illuminate\Database\Eloquent\Collection;
use Lorisleiva\Actions\Concerns\AsAction;

class ListWorkshopMembers
{
    use AsAction;

    /**
     * @return Collection<int, WorkshopMember>
     */
    public function handle(Workshop $workshop): Collection
    {
        return $workshop->members()
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();
    }
}
