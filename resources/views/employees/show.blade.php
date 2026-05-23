@extends('layouts.admin')

@section('content')

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --primary: #000000; /* Matched to black */
        --bg-main: #f1f5f9;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --border-black: #000000; /* Set to solid black */
    }

    body { background-color: var(--bg-main); font-family: 'Inter', sans-serif; }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
    }

    .btn-back-link {
        text-decoration: none;
        color: var(--text-muted);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: 0.2s;
    }

    .btn-back-link:hover { color: var(--text-dark); }

    /* Profile Header Section with Black Border */
    .profile-banner {
        background: white;
        border: 1px solid var(--border-black); /* Small black border */
        border-radius: 16px;
        padding: 2.5rem;
        display: flex;
        align-items: center;
        gap: 2.5rem;
        box-shadow: 6px 6px 0px rgba(0,0,0,0.1); /* SaaS solid shadow */
        margin-bottom: 2rem;
    }

    .avatar-frame {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        padding: 4px;
        border: 2px solid var(--border-black); /* Black border for avatar */
        flex-shrink: 0;
        background: white;
    }

    .avatar-img {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
    }

    .header-info h1 {
        font-size: 2.25rem;
        font-weight: 800;
        color: var(--text-dark);
        margin: 0;
        letter-spacing: -0.02em;
    }

    .header-info p {
        font-size: 1.1rem;
        color: var(--text-muted);
        margin-top: 0.25rem;
    }

    /* Detail Grid Section */
    .section-title {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: var(--text-dark);
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    .info-card {
        background: white;
        border: 1px solid var(--border-black); /* Small black border */
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 4px 4px 0px rgba(0,0,0,0.05); /* SaaS solid shadow */
    }

    .info-row {
        display: flex;
        border-bottom: 1px solid #f1f1f1;
        transition: 0.2s;
    }

    .info-row:last-child { border-bottom: none; }
    .info-row:hover { background: #fdfdfd; }

    .info-label {
        width: 180px;
        padding: 1rem;
        background: #fafafa;
        color: var(--text-muted);
        font-size: 0.85rem;
        font-weight: 700;
        border-right: 1px solid var(--border-black); /* Internal black divider */
        display: flex;
        align-items: center;
    }

    .info-value {
        padding: 1rem;
        color: var(--text-dark);
        font-weight: 600;
        font-size: 0.95rem;
        flex-grow: 1;
    }

    .btn-edit-profile {
        background: var(--primary);
        color: white;
        padding: 0.7rem 1.8rem;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
        transition: 0.3s;
        border: 1px solid var(--border-black); 
    }

    .btn-edit-profile:hover { 
        background: #222; 
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    @media (max-width: 768px) {
        .detail-grid { grid-template-columns: 1fr; }
        .profile-banner { flex-direction: column; text-align: center; }
    }

</style>

<div class="container py-4">
    
    <div class="page-header">
        <a href="{{ route('employees.index') }}" class="btn-back-link">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back to Directory
        </a>
        <a href="{{ route('employees.edit', $employee->id) }}" class="btn-edit-profile">Edit Profile</a>
    </div>

    <div class="profile-banner">
        <div class="avatar-frame">
            <img src="{{ $employee->photo ? '/uploads/'.$employee->photo : 'https://ui-avatars.com/api/?name='.urlencode($employee->name).'&background=000&color=fff' }}" class="avatar-img">
        </div>
        <div class="header-info">
            <h1>{{ $employee->name }}</h1>
            <p>{{ $employee->position }}</p>
            <div class="mt-3">
                <span class="badge bg-light text-dark border border-dark px-3 py-2 rounded-pill">
                    <span class="text-success me-1">●</span> Active Employee
                </span>
            </div>
        </div>
    </div>

    <div class="detail-grid">
        <div>
            <h3 class="section-title">Personal & Financial</h3>
            <div class="info-card">
                <div class="info-row">
                    <div class="info-label">Full Name</div>
                    <div class="info-value">{{ $employee->name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Current Salary</div>
                    <div class="info-value text-dark font-bold">${{ number_format($employee->salary, 2) }} / Month</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Position</div>
                    <div class="info-value">{{ $employee->position }}</div>
                </div>
            </div>
        </div>

        <div>
            <h3 class="section-title">Employment Details</h3>
            <div class="info-card">
                <div class="info-row">
                    <div class="info-label">Employee ID</div>
                    <div class="info-value">#{{ $employee->employee_code }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Join Date</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($employee->join_date)->format('F d, Y') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Work Anniversary</div>
                    <div class="info-value text-muted">{{ \Carbon\Carbon::parse($employee->join_date)->diffForHumans() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
