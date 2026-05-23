@extends('layouts.admin')

@section('content')

<style>
    :root {
        --primary: #000000;
        --border-black: #000000;
        --text-main: #0f172a;
        --text-muted: #64748b;
        --bg-secondary: #f8fafc;
    }

    .form-container {
        max-width: 650px;
        margin: 2rem auto;
        background: #ffffff;
        padding: 3rem;
        border-radius: 16px;
        border: 1px solid var(--border-black);
        box-shadow: 6px 6px 0px rgba(0,0,0,0.1);
    }

    .form-title {
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--text-main);
        letter-spacing: -0.02em;
    }

    .form-subtitle {
        color: var(--text-muted);
        font-size: 0.95rem;
        margin-bottom: 2rem;
    }

    .form-label {
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--text-main);
        margin-bottom: 0.5rem;
    }

    .form-control {
        border-radius: 10px;
        padding: 0.8rem 1rem;
        border: 1px solid var(--border-black);
        transition: 0.2s;
        font-size: 1rem;
    }

    .form-control:focus {
        border-color: var(--border-black) !important;
        box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.05);
        outline: none;
    }

    .input-group-text {
        background: var(--bg-secondary);
        border: 1px solid var(--border-black);
        border-right: none;
        border-radius: 10px 0 0 10px;
        font-weight: 600;
        padding: 0.8rem 1rem;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 2rem;
    }

    .btn-primary-custom {
        background: #000000 !important;
        border: 1px solid #000000 !important;
        color: #ffffff !important;
        flex: 2;
        padding: 0.9rem;
        border-radius: 10px;
        font-weight: 700;
        transition: all 0.3s ease;
        text-align: center;
    }

    .btn-primary-custom:hover {
        background: #222222 !important;
        transform: translateY(-2px);
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    }

    .btn-cancel {
        background: #ffffff;
        color: var(--text-main);
        flex: 1;
        padding: 0.9rem;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        text-align: center;
        border: 1px solid var(--border-black);
        transition: 0.2s;
    }

    .btn-cancel:hover {
        color: #ef4444;
        background: #fffafa;
        border-color: #ef4444;
    }

    input[type="file"].form-control {
        padding: 0.7rem;
    }

    .preview-img {
        border: 1px solid #000;
        padding: 2px;
        background: white;
    }
</style>

<div class="form-container">

    <div class="text-center mb-4">
        <h2 class="form-title">
            {{ isset($employee) ? 'Edit Employee' : 'Add New Employee' }}
        </h2>
        <p class="form-subtitle">
            {{ isset($employee)
                ? 'Update employee details below.'
                : 'Fill in the details to create a new employee.' }}
        </p>
    </div>

    <form action="{{ isset($employee) ? route('employees.update', $employee->id) : route('employees.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @if(isset($employee)) @method('PUT') @endif

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ $employee->name ?? '' }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Position</label>
            <input type="text" name="position" class="form-control" value="{{ $employee->position ?? '' }}" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Salary</label>
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" name="salary" class="form-control" value="{{ $employee->salary ?? '' }}" required style="border-left: none;">
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Join Date</label>
                <input type="date" name="join_date" class="form-control"
                    value="{{ old('join_date', isset($employee->join_date) ? date('Y-m-d', strtotime($employee->join_date)) : '') }}"
                    required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Employee Photo</label>
            <input type="file" name="photo" class="form-control" accept="image/*">

            @if(isset($employee) && $employee->photo)
                <div class="mt-3">
                    <img src="/uploads/{{ $employee->photo }}" width="65" height="65" class="rounded-circle preview-img">
                </div>
            @endif
        </div>

        <div class="form-actions">
            <a href="{{ route('employees.index') }}" class="btn-cancel">Cancel</a>
            <button type="submit" class="btn btn-primary-custom">
                {{ isset($employee) ? 'Update Employee' : 'Create Employee' }}
            </button>
        </div>

    </form>
</div>

@endsection