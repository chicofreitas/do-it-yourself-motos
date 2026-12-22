<?php

namespace App\Domain\Workshop\Enums;

enum WorkshopMemberStatus: string
{
    case Invited = 'invited';
    case Active = 'active';
    case Suspended = 'suspended';
}
