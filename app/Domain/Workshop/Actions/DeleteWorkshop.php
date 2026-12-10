<?php

namespace App\Domain\Workshop\Actions;

use App\Domain\Workshop\Models\Workshop;
use Lorisleiva\Actions\Concerns\AsAction;

class DeleteWorkshop
{
    use AsAction;

    public function handle(Workshop $workshop): void
    {
        $workshop->delete();
    }
}
