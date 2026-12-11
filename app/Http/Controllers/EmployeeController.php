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

        return view('employees.edit', compact('employee', 'assignedProducts', 'requests', 'availableProducts'));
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

    public function destroy(Employee $employee)
    {
        if ($employee->products()->exists()) {
            return redirect()->route('employees.index')->with('error', 'Cannot delete employee because they have assigned products.');
        }

        DB::transaction(function () use ($employee) {
            // Delete only the account actually linked to this employee; an
            // unrelated account that happens to share the email is untouched.
            $employee->user?->delete();
            $employee->delete();
        });

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
