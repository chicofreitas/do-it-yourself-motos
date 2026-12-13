<?php

namespace App\Domain\Geography\Actions;

use App\Domain\Geography\Models\City;
use Illuminate\Database\Eloquent\Collection;
use Lorisleiva\Actions\Concerns\AsAction;

class ListCities
{
    use AsAction;

    /**
     * @return Collection<int, City;>
     */
    public function handle(): Collection
    {
        return City::query()
            ->orderBy('name')
            ->get();
    }
}
