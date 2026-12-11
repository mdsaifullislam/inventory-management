<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employee = $this->route('employee');
        $employeeId = $employee ? $employee->id : null;

        return [
            'employee_id' => ['required', 'string', 'max:255', 'unique:employees,employee_id,' . $employeeId],
            'name' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'max:255'],
            // The linked user account (employees.user_id) may keep its own
            // email; any other account's email is a collision.
            'email' => [
                'required', 'email', 'max:255',
                'unique:employees,email,' . $employeeId,
                Rule::unique('users', 'email')->ignore($employee?->user_id),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
        ];
    }
}
