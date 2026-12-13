<?php

namespace App\Domain\Geography\Actions;

use App\Domain\Geography\Models\City;
use Lorisleiva\Actions\Concerns\AsAction;

class DeleteCity
{
    use AsAction;

    public function handle(City $city): void
    {
        $city->delete();
    }
}
