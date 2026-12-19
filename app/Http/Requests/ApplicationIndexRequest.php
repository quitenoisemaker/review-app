<?php

namespace App\Http\Requests;

use App\Enums\ApplicationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplicationIndexRequest extends FormRequest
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
            'role_id' => ['nullable', 'integer', 'exists:roles,id'],
            'status' => ['nullable', 'string', Rule::enum(ApplicationStatus::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role_id.exists' => 'The selected role could not be found.',
            'status.enum' => 'The selected status filter is invalid.',
        ];
    }

    public function roleId(): ?int
    {
        $roleId = $this->validated('role_id');

        return $roleId !== null && $roleId !== ''
            ? (int) $roleId
            : null;
    }

    public function status(): ?ApplicationStatus
    {
        $status = $this->validated('status');

        return is_string($status) && $status !== ''
            ? ApplicationStatus::from($status)
            : null;
    }
}
