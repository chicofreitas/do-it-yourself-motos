<?php

namespace App\Domain\Workshop\Enums;

enum WorkshopRole: string
{
    case Owner = 'owner';
    case Manager = 'manager';
    case Mechanic = 'mechanic';
}
