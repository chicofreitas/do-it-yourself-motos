<?php

namespace App\Domain\Workshop\Http\Requests;

use App\Domain\Workshop\Models\Workshop;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkshopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Workshop $workshop */
        $workshop = $this->route('workshop');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:150'],
            'slug' => ['sometimes', 'required', 'string', 'max:180', Rule::unique('workshops', 'slug')->ignore($workshop)],
            'document' => ['sometimes', 'required', 'string', 'max:20'],
            'email' => ['sometimes', 'required', 'email', 'max:255'],
            'phone' => ['sometimes', 'required', 'string', 'max:20'],
            'zip_code' => ['sometimes', 'required', 'string', 'max:10'],
            'street' => ['sometimes', 'required', 'string', 'max:150'],
            'number' => ['sometimes', 'required', 'string', 'max:20'],
            'complement' => ['sometimes', 'required', 'string', 'max:100'],
            'neighborhood' => ['sometimes', 'required', 'string', 'max:100'],
            'city_id' => ['sometimes', 'required', 'integer', 'exists:cities,id'],
            'description' => ['sometimes', 'nullable', 'string'],
            'logo_path' => ['sometimes', 'required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'required', 'boolean'],
        ];
    }
}
