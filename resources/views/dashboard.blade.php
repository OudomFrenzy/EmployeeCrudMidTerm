@extends('layouts.admin')

@section('content')

<style>
    :root {
        --primary: #000000;
        --bg-main: #f8fafc;
        --text-dark: #0f172a;
        --text-muted: #64748b;
        --card-bg: #ffffff;
        --border: #090909;
    }

    body {
        background: var(--bg-main);
        font-family: 'Inter', -apple-system, sans-serif;
    }

    .page-header {
        margin-top: 20px;
        margin-bottom: 2.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    .page-header {
        margin-top: 20px;
        margin-bottom: 0.5rem; /* Change this value. Lower = Closer */
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    /* SaaS Stat Cards */
    .stat-card {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.5rem;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.08);
    }

    .stat-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--text-dark);
        letter-spacing: -0.03em;
    }

    /* Status Component */
    .status-container {
        background: var(--card-bg);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #dcfce7;
    }

    .status-dot {
        height: 8px;
        width: 8px;
        background-color: #22c55e;
        border-radius: 50%;
        margin-right: 8px;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.15);
    }

    /* FIXED BLACK BUTTON */
    .btn-action {
        background: #000000 !important;
        color: #ffffff !important;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease-in-out;
        border: none !important;
        display: inline-block;
    }

    .btn-action:hover {
        background: #1a1a1a !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transform: translateY(-1px);
    }
</style>

<div class="page-header">
    <div>
        <h1 style="font-family: 'Inter', sans-serif; margin-left: 10px; font-weight: 800; font-size: 1.75rem; margin-bottom: 0;">
            Dashboard View
        </h1>
        <p class="text-muted" style="font-family: 'Inter', sans-serif; margin-left: 10px; margin-top: 4px; font-size: 0.9rem;">
            Monitor your team's performance and key metrics at a glance.
        </p>
    </div>
    
    <a href="{{ route('employees.index') }}" class="btn-action">
        Manage Directory
    </a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                Total Headcount
            </div>
            <div class="stat-value">
                {{ $totalEmployees }}
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Monthly Payroll
            </div>
            <div class="stat-value">
                ${{ number_format($totalSalary, 0) }}
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                Avg. Comp
            </div>
            <div class="stat-value">
                ${{ number_format($avgSalary, 0) }}
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="status-container">
            <span style="font-size: 0.9rem; font-weight: 500; color: var(--text-dark);">
                Core HR Services
            </span>
            <div class="status-badge">
                <span class="status-dot"></span>
                System Operational
            </div>
        </div>
    </div>
</div>

@endsection