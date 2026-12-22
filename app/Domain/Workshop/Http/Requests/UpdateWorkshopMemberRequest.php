<?php

namespace App\Domain\Workshop\Http\Requests;

use App\Domain\Workshop\Enums\WorkshopMemberStatus;
use App\Domain\Workshop\Enums\WorkshopRole;
use App\Domain\Workshop\Models\Workshop;
use App\Domain\Workshop\Models\WorkshopMember;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkshopMemberRequest extends FormRequest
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
        /** @var WorkshopMember $member */
        $member = $this->route('member');

        return [
            'user_id' => [
                'sometimes',
                'required',
                'uuid',
                'exists:users,id',
                Rule::unique('workshop_members', 'user_id')
                    ->where('workshop_id', $workshop->id)
                    ->ignore($member),
            ],
            'role' => ['sometimes', 'required', Rule::enum(WorkshopRole::class)],
            'status' => ['sometimes', 'required', Rule::enum(WorkshopMemberStatus::class)],
            'invited_by' => ['sometimes', 'nullable', 'uuid', 'exists:users,id'],
            'invited_at' => ['sometimes', 'nullable', 'date'],
            'joined_at' => ['sometimes', 'nullable', 'date'],
        ];
    }
}
