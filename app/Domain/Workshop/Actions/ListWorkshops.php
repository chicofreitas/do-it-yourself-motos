<?php

namespace App\Domain\Workshop\Actions;

use App\Domain\Workshop\Models\Workshop;
use Illuminate\Database\Eloquent\Collection;
use Lorisleiva\Actions\Concerns\AsAction;

class ListWorkshops
{
    use AsAction;

    /**
     * @return Collection<int, Workshop>
     */
    public function handle(): Collection
    {
        return Workshop::query()
            ->orderBy('name')
            ->get();
    }
}
