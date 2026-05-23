<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // Show all employees with improved search functionality
    public function index(Request $request)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $search = $request->search;

        $employees = Employee::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('position', 'like', "%{$search}%");
        })->get();

        return view('employees.index', compact('employees'));
    }

    // Show create form
    public function create()
    {
        return view('employees.create');
    }

    // Store new employee with photo upload and auto-code
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'salary' => 'required|numeric',
            'join_date' => 'required|date',
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        // Employee code generation
        $last = Employee::latest()->first();
        $number = $last ? intval(substr($last->employee_code, 1)) + 1 : 1;
        $code = 'B' . str_pad($number, 3, '0', STR_PAD_LEFT);

        // Photo upload logic
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $photoPath = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $photoPath);
        }

        Employee::create([
            'employee_code' => $code,
            'name' => $request->name,
            'position' => $request->position,
            'salary' => $request->salary,
            'join_date' => $request->join_date,
            'photo' => $photoPath
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee added successfully');
    }

    // Show single employee using ID lookup
    public function show($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.show', compact('employee'));
    }

    // Show edit form
    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    // Update employee
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'salary' => 'required|numeric'
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')
                         ->with('success', 'Employee updated successfully');
    }

    // Delete employee
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
                         ->with('success', 'Employee deleted successfully');
    }
}
