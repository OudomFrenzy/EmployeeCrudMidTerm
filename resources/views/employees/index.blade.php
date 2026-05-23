@extends('layouts.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 style="font-family: 'Inter', sans-serif; margin-left: 10px; font-weight: 800; margin-bottom: 0;">
            Employees Management
        </h3>
        <p class="text-muted" style="font-family: 'Inter', sans-serif; margin-left: 10px; margin-top: 4px; font-size: 0.9rem; margin-bottom: 0;">
            Manage your employee records.
        </p>
    </div>

    <!-- Right Side: Small Search and Add Button together -->
    <div class="d-flex align-items-center gap-2">
        <!-- Compact Search Form -->
        <form action="{{ route('employees.index') }}" method="GET" class="m-0">
            <div class="input-group" style="width: 150px;"> <!-- Very small width -->
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Search..."
                    value="{{ request('search') }}"
                    class="form-control"
                    style="border: 1px solid #000000; border-radius: 8px 0 0 8px; padding: 6px 10px; font-size: 0.85rem;"
                >
                <button class="btn btn-dark" type="submit" style="border-radius: 0 8px 8px 0; border: 1px solid #000000; padding: 6px 10px;">
                    <i class="bi bi-search"></i> 
                </button>
            </div>
        </form>

        <!-- Add Employee Button -->
        <a href="/employees/create" 
           class="btn" 
           style="background-color: #000000 !important; color: #ffffff !important; border: none !important; border-radius: 8px; padding: 6px 15px; font-weight: 600; font-size: 0.85rem; transition: 0.3s;"
           onmouseover="this.style.backgroundColor='#1a1a1a';"
           onmouseout="this.style.backgroundColor='#000000';">
            Add Employee
        </a>
    </div>
</div>

<div class="card shadow-sm" style="border-radius: 15px; border: 1px solid #000000 !important; overflow: hidden;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead style="background:#000000; color:white;">
                    <tr>
                        <th class="p-3">Photo</th>
                        <th class="p-3">ID</th>
                        <th class="p-3">Name</th>
                        <th class="p-3">Position</th>
                        <th class="p-3">Salary</th>
                        <th class="p-3">Join Date</th>
                        <th class="p-3 text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($employees as $employee)
                <tr style="border-bottom:1px solid #f1f1f1;">
                    <td class="p-3">
                        @if($employee->photo)
                            <img src="/uploads/{{ $employee->photo }}" width="45" height="45" class="rounded-circle shadow-sm" style="object-fit: cover; border: 1px solid #ddd;">
                        @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; border: 1px solid #eee;">
                                <small class="text-muted" style="font-size: 10px;">N/A</small>
                            </div>
                        @endif
                    </td>

                    <td class="p-3">
                        <span class="badge bg-light text-dark border" style="border-color: #000 !important;">
                            {{ $employee->employee_code }}
                        </span>
                    </td>

                    <td class="p-3 fw-semibold">{{ $employee->name }}</td>
                    <td class="p-3 text-muted">{{ $employee->position }}</td>
                    <td class="p-3">
                        <span class="badge bg-success" style="font-weight: 500;">
                            ${{ number_format($employee->salary, 2) }}
                        </span>
                    </td>
                    <td class="p-3">{{ $employee->join_date }}</td>

                    <td class="p-3 text-center">
                        <a href="{{ route('employees.show', $employee->id) }}" class="btn btn-sm btn-outline-dark me-1" style="border-radius: 6px;">View</a>
                        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-dark me-1" style="border-radius: 6px;">Edit</a>
                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" style="border-radius: 6px;" onclick="return confirm('Delete?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
