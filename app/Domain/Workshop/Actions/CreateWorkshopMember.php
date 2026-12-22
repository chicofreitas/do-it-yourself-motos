<?php

namespace App\Domain\Workshop\Actions;

use App\Domain\Workshop\Models\Workshop;
use App\Domain\Workshop\Models\WorkshopMember;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateWorkshopMember
{
    use AsAction;

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Workshop $workshop, array $data): WorkshopMember
    {
        return $workshop->members()->create($data);
    }
}
