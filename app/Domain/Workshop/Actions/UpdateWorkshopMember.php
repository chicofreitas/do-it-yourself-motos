<?php

namespace App\Domain\Workshop\Actions;

use App\Domain\Workshop\Models\WorkshopMember;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateWorkshopMember
{
    use AsAction;

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(WorkshopMember $member, array $data): WorkshopMember
    {
        $member->update($data);

        return $member->refresh();
    }
}
