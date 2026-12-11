<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
                // The linked employee profile may share the email. If the
                // backfill missed the link, keeping the current email
                // must not collide with the user's own unlinked employee
                // record (edit deadlock); taking another employee's
                // email is still rejected.
                function (string $attribute, mixed $value, \Closure $fail) {
                    $user = $this->user();
                    $collides = \App\Models\Employee::query()
                        ->whereRaw('LOWER(email) = ?', [strtolower((string) $value)])
                        ->when($user->employee?->id, fn ($q) => $q->where('id', '!=', $user->employee->id))
                        ->exists();

                    $keepingOwnEmail = ! $user->employee
                        && strtolower((string) $value) === strtolower((string) $user->email);

                    if ($collides && ! $keepingOwnEmail) {
                        $fail('The email has already been taken.');
                    }
                },
            ],
        ];
    }
}
