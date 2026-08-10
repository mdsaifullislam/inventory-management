<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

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
        
        $employee = Employee::create($validated);

        \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role' => 'employee',
        ]);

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
        
        $user = \App\Models\User::where('email', $employee->email)->first();
        $requests = $user 
            ? \App\Models\ProductRequest::where('user_id', $user->id)->with('product')->latest()->get() 
            : collect();

        return view('employees.edit', compact('employee', 'assignedProducts', 'requests', 'availableProducts'));
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $oldEmail = $employee->email;
        $employee->update($request->validated());

        if ($oldEmail !== $employee->email) {
            \App\Models\User::where('email', $oldEmail)->update([
                'name' => $employee->name,
                'email' => $employee->email,
            ]);
        } else {
            \App\Models\User::where('email', $employee->email)->update([
                'name' => $employee->name,
            ]);
        }

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->products()->exists()) {
            return redirect()->route('employees.index')->with('error', 'Cannot delete employee because they have assigned products.');
        }

        \App\Models\User::where('email', $employee->email)->delete();
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
