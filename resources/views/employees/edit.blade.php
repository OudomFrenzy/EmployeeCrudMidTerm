<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #010114;
            --primary-hover: #020112;
            --border: #000000; /* Changed to small black */
            --text-main: #0f172a;
            --text-muted: #64748b;
            --bg-body: #f8fafc;
            --bg-secondary: #f1f5f9;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
        }

        .breadcrumb-text {
            font-size: 0.875rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        .saas-card {
            border: 1px solid #000000; /* Small black border */
            border-radius: 20px;
            box-shadow: 4px 4px 0px rgba(0, 0, 0, 0.1); /* SaaS style shadow */
            background: #ffffff;
            padding: 2.5rem;
        }

        .form-title {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text-main);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 1px solid #000000; /* Small black border */
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(0, 0, 0, 0.05);
            outline: none;
        }

        .input-group-text {
            background: var(--bg-secondary);
            border: 1px solid #000000; /* Small black border */
            border-right: none;
            border-radius: 10px 0 0 10px;
            color: var(--text-muted);
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 1.5rem;
        }

        .btn-save {
            background: var(--primary);
            color: white;
            flex: 2;
            padding: 0.8rem;
            border-radius: 12px;
            font-weight: 700;
            border: 1px solid #000000; /* Small black border */
            transition: 0.2s;
        }

        .btn-save:hover {
            background: #222;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .btn-cancel {
            background: #ffffff;
            color: var(--text-main);
            flex: 1;
            padding: 0.8rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            border: 1px solid #000000; /* Small black border */
            transition: 0.2s;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-cancel:hover {
            background: var(--bg-secondary);
            color: #ef4444; 
        }
    </style>
</head>

<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <div class="mb-3 breadcrumb-text">
                <span class="opacity-50">Employees</span> / <span class="text-dark">Edit Employee</span>
            </div>

            <div class="saas-card">
                <div class="mb-4">
                    <h4 class="form-title mb-1">Edit Employee</h4>
                    <p class="text-muted small">Update information for <span class="fw-semibold text-dark">{{ $employee->name }}</span></p>
                </div>

                <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" name="name" id="name" value="{{ $employee->name }}" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="position" class="form-label">Job Position</label>
                        <input type="text" name="position" id="position" value="{{ $employee->position }}" class="form-control">
                    </div>

                    <div class="mb-4">
                        <label for="salary" class="form-label">Annual Salary</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border: 1px solid #000; border-right: none;">$</span>
                            <input type="number" name="salary" id="salary" value="{{ $employee->salary }}" class="form-control">
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('employees.index') }}" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-save">Update Profile</button>
                    </div>
                </form>
            </div>

            <p class="text-center mt-4 text-muted small" style="font-size: 0.75rem;">
                Last updated: {{ $employee->updated_at->format('M d, Y') }}
            </p>
        </div>
    </div>
</div>

</body>
</html>
