<?php

namespace App\Domain\Workshop\Actions;

use App\Domain\Workshop\Models\WorkshopMember;
use Lorisleiva\Actions\Concerns\AsAction;

class DeleteWorkshopMember
{
    use AsAction;

    public function handle(WorkshopMember $member): void
    {
        $member->delete();
    }
}
