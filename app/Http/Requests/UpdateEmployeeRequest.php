<?php

namespace App\Http\Requests;

use App\Models\User;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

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
            'email' => [
                'required', 'email', 'max:255',
                'unique:employees,email,' . $employeeId,
                // The linked login may keep its own email. For an employee
                // the backfill missed, keeping their current email must
                // not collide with their own (still unlinked) account --
                // otherwise every edit deadlocks until relinked. Changing
                // to a *different* account's email is still rejected.
                function (string $attribute, mixed $value, Closure $fail) use ($employee) {
                    $collides = User::query()
                        ->whereRaw('LOWER(email) = ?', [strtolower((string) $value)])
                        ->when($employee?->user_id, fn ($q) => $q->where('id', '!=', $employee->user_id))
                        ->exists();

                    $keepingOwnEmail = $employee
                        && ! $employee->user_id
                        && strtolower((string) $value) === strtolower((string) $employee->email);

                    if ($collides && ! $keepingOwnEmail) {
                        $fail('The email has already been taken.');
                    }
                },
            ],
            'phone' => ['nullable', 'string', 'max:50'],
        ];
    }
}
