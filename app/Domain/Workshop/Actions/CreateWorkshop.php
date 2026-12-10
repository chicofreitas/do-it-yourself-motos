<?php

namespace App\Domain\Workshop\Actions;

use App\Domain\Workshop\Models\Workshop;
use Lorisleiva\Actions\Concerns\AsAction;

class CreateWorkshop
{
    use AsAction;

    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(array $data): Workshop
    {
        return Workshop::create($data);
    }
}
