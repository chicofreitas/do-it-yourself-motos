<?php

namespace App\Domain\Workshop\Actions;

use App\Domain\Workshop\Models\Workshop;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateWorkshop
{
    use AsAction;

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Workshop $workshop, array $data): Workshop
    {
        $workshop->update($data);

        return $workshop->refresh();
    }
}
