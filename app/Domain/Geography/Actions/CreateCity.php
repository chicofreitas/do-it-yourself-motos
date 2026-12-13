<?php

namespace App\Domain\Geography\Actions;

use App\Domain\Geography\Models\City;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateCity
{
    use AsAction;

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(array $data): City
    {
        return City::create($data);
    }
}
