<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'employee_id',
        'name',
        'department',
        'designation',
        'email',
        'phone',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($employee) {
            if (empty($employee->employee_id) || $employee->employee_id === '[Auto-generated]') {
                $latestEmployee = Employee::where('employee_id', 'like', 'EMP-%')
                    ->latest('id')
                    ->value('employee_id');

                $nextNumber = 1;
                if ($latestEmployee) {
                    preg_match('/\d+$/', $latestEmployee, $matches);
                    if (!empty($matches)) {
                        $lastNumber = (int) $matches[0];
                        $nextNumber = $lastNumber + 1;
                    }
                }

                $employee->employee_id = 'EMP-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * For an employee the backfill missed (case-variant or diverged
     * email, duplicate match): the unlinked login account whose email
     * matches this employee's case-insensitively, if any. Used by the
     * relink action and the delete guard; null when already linked or
     * no candidate exists. An account linked to another employee is
     * never a candidate.
     */
    public function unlinkedMatchingUser(): ?User
    {
        if ($this->user_id) {
            return null;
        }

        return User::query()
            ->whereRaw('LOWER(email) = ?', [strtolower((string) $this->email)])
            ->whereDoesntHave('employee')
            ->orderBy('id')
            ->first();
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
