<?php

namespace App\Domain\Workshop\Http\Requests;

use App\Domain\Workshop\Enums\WorkshopMemberStatus;
use App\Domain\Workshop\Enums\WorkshopRole;
use App\Domain\Workshop\Models\Workshop;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWorkshopMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Workshop $workshop */
        $workshop = $this->route('workshop');

        return [
            'user_id' => [
                'required',
                'uuid',
                'exists:users,id',
                Rule::unique('workshop_members', 'user_id')->where('workshop_id', $workshop->id),
            ],
            'role' => ['required', Rule::enum(WorkshopRole::class)],
            'status' => ['required', Rule::enum(WorkshopMemberStatus::class)],
            'invited_by' => ['nullable', 'uuid', 'exists:users,id'],
            'invited_at' => ['nullable', 'date'],
            'joined_at' => ['nullable', 'date'],
        ];
    }
}
