<?php

namespace App\Http\Requests;

use App\Enums\ApplicationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApplicationDecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::enum(ApplicationStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'A decision status is required.',
            'status.string' => 'The decision status must be a valid text value.',
            'status.enum' => 'The selected status is not supported. Choose Shortlisted or Declined.',
        ];
    }

    public function status(): ApplicationStatus
    {
        return ApplicationStatus::from((string) $this->validated('status'));
    }
}
