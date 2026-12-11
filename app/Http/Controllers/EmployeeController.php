<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request)
    {
        $employees = Employee::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->get('search');
                $query->where(function ($q) use ($search) {
                    $q->where('employee_id', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('department', 'like', "%{$search}%")
                        ->orWhere('designation', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(StoreEmployeeRequest $request)
    {
        $validated = $request->validated();

        // Employee profile + login account are created atomically: a failure
        // midway must not leave an orphan profile blocking the email.
        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
                'role' => 'employee',
            ]);

            Employee::create([
                'user_id' => $user->id,
                'employee_id' => $validated['employee_id'] ?? null,
                'name' => $validated['name'],
                'department' => $validated['department'],
                'designation' => $validated['designation'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
            ]);
        });

        return redirect()->route('employees.index')->with('success', 'Employee registered successfully.');
    }

    public function show(Employee $employee)
    {
        return $this->edit($employee);
    }

    public function edit(Employee $employee)
    {
        $assignedProducts = $employee->products()->with(['category', 'warehouse'])->get();
        
        $availableProducts = \App\Models\Product::whereNull('employee_id')
            ->whereIn('status', ['Available', 'In Stock'])
            ->orderBy('name')
            ->get();
        
        $user = $employee->user;
        $requests = $user 
            ? \App\Models\ProductRequest::where('user_id', $user->id)->with('product')->latest()->get() 
            : collect();

        // Backfill-missed employees get an explicit relink path instead
        // of an edit/delete deadlock.
        $relinkCandidate = $employee->unlinkedMatchingUser();

        return view('employees.edit', compact('employee', 'assignedProducts', 'requests', 'availableProducts', 'relinkCandidate'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        DB::transaction(function () use ($request, $employee) {
            $employee->update($request->validated());

            // Sync the linked account by foreign key, never by email match.
            $employee->user?->update([
                'name' => $employee->name,
                'email' => $employee->email,
            ]);
        });

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    /**
     * Link an employee the email backfill missed to the unlinked login
     * account with the matching (case-insensitive) email. Explicit admin
     * action from the edit page; never guesses beyond that one candidate.
     */
    public function relink(Employee $employee)
    {
        if ($employee->user_id) {
            return redirect()->route('employees.edit', $employee)
                ->with('error', 'This employee is already linked to a login account.');
        }

        $candidate = $employee->unlinkedMatchingUser();

        if (! $candidate) {
            return redirect()->route('employees.edit', $employee)
                ->with('error', 'No unlinked login account matches this employee\'s email. Update the employee email to match the account, then relink.');
        }

        // Conditional update: if another request linked this employee or
        // claimed the account in the meantime, the unique index / row
        // count stops us instead of stealing the link.
        try {
            $linked = Employee::whereKey($employee->id)
                ->whereNull('user_id')
                ->update(['user_id' => $candidate->id]);
        } catch (\Illuminate\Database\QueryException) {
            $linked = 0; // account was claimed by another employee first
        }

        if (! $linked) {
            return redirect()->route('employees.edit', $employee)
                ->with('error', 'This employee was linked by someone else in the meantime.');
        }

        return redirect()->route('employees.edit', $employee)
            ->with('success', 'Employee linked to login account ' . $candidate->email . '.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->products()->exists()) {
            return redirect()->route('employees.index')->with('error', 'Cannot delete employee because they have assigned products.');
        }

        $linkedUser = $employee->user;

        // An unlinked same-email account might be this employee's login
        // that the backfill missed. Deleting only the profile would
        // leave a live login behind, so block until the admin either
        // relinks (then delete removes the login too) or changes the
        // employee email if the account is genuinely unrelated.
        if (! $linkedUser && $employee->unlinkedMatchingUser()) {
            return redirect()->route('employees.index')->with('error',
                'Cannot delete yet: an unlinked login account shares this employee\'s email. '
                . 'Open Edit and relink it first if it is their account (deleting then removes the login too), '
                . 'or change the employee email if the account is unrelated.');
        }

        // Never let employee deletion take out an admin login, the acting
        // admin, or the last admin: delete the profile only and say so.
        $keepLogin = $linkedUser && (
            $linkedUser->isAdmin()
            || $linkedUser->id === auth()->id()
            || ($linkedUser->role === 'admin' && User::where('role', 'admin')->count() <= 1)
        );

        DB::transaction(function () use ($employee, $linkedUser, $keepLogin) {
            if ($linkedUser && ! $keepLogin) {
                // products.created_by is a restrict FK: reassign anything
                // this login created to the acting admin so the delete
                // cannot 500 and strand the employee.
                \App\Models\Product::where('created_by', $linkedUser->id)
                    ->update(['created_by' => auth()->id()]);
                $linkedUser->delete();
            }
            $employee->delete();
        });

        return redirect()->route('employees.index')->with('success',
            $keepLogin
                ? 'Employee deleted. Their admin login account was kept (admin accounts are never deleted via an employee record).'
                : 'Employee deleted successfully.');
    }
}
