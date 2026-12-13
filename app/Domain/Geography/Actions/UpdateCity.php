<?php

namespace App\Domain\Geography\Actions;

use App\Domain\Geography\Models\City;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateCity
{
    use AsAction;

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(City $city, array $data): City
    {
        $city->update($data);

        return $city->refresh();
    }
}
