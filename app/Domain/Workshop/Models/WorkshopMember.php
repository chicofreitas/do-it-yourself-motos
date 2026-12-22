<?php

namespace App\Domain\Workshop\Models;

use App\Domain\Workshop\Enums\WorkshopMemberStatus;
use App\Domain\Workshop\Enums\WorkshopRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use App\Domain\Workshop\Policies\WorkshopMemberPolicy;

#[Fillable([
    'user_id',
    'role',
    'status',
    'invited_by',
    'invited_at',
    'joined_at',
])]
#[UsePolicy(WorkshopMemberPolicy::class)]
class WorkshopMember extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'role' => WorkshopRole::class,
            'status' => WorkshopMemberStatus::class,
            'invited_at' => 'datetime',
            'joined_at' => 'datetime',
        ];
    }

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }
}
