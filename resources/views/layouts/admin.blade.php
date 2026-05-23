<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        :root {
            --sidebar-width: 240px; 
            --header-height: 60px;
            --primary-color: #000000;
            --bg-color: #f8fafc;
            --border-color: #000000;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            color: var(--text-main);
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: #ffffff;
            border-right: 1px solid var(--border-color);
            padding: 1.25rem 0.85rem;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        /* BRAND SECTION - LOGO LEFT, TEXT RIGHT */
        .sidebar-brand {
            text-decoration: none !important;
            margin-bottom: 2.5rem;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 0.5rem;
        }

        .logo-svg {
            width: 32px; /* Small logo size */
            height: auto;
            display: block;
        }

        .brand-text {
            font-size: 1rem;
            font-weight: 800;
            color: #000;
            text-transform: uppercase;
            letter-spacing: -0.02em;
        }

        /* NAV LINKS */
        .nav-link {
            color: var(--text-muted);
            padding: 0.7rem 0.85rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 4px;
            font-size: 0.85rem;
            text-decoration: none;
        }

        .nav-link:hover {
            background: #f1f5f9;
            color: var(--primary-color);
        }

        .nav-link.active {
            background: var(--primary-color) !important;
            color: #ffffff !important;
        }

        /* TOP NAVIGATION */
        .main-content { margin-left: var(--sidebar-width); }

        .top-nav {
            height: var(--header-height);
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0 1.5rem;
            background: #ffffff;
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 12px;
            border: 1px solid #000000;
            border-radius: 4px;
            background: #fff;
            text-decoration: none;
            color: inherit;
        }

        .avatar-circle {
            width: 24px;
            height: 24px;
            border-radius: 2px;
            background: #000000;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.65rem;
        }

        .user-name { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; }

        .btn-logout {
            background: #efeded;
            border: 1px solid #080101;
            color: #090909;
            padding: 0.6rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-logout:hover {
          background: #8b0a0a; 
          color: white;
           box-shadow: 0px 0px 10px 2px rgba(164, 12, 12, 0.3); 
        }


        .content-body { padding: 1.5rem; }
    </style>
</head>
<body>

@php $user = Auth::user(); @endphp

<aside class="sidebar">
    <a href="/dashboard" class="sidebar-brand">
        <svg class="logo-svg" viewBox="0 0 300 250" xmlns="http://www.w3.org/2000/svg">
            <path d="M150 20 L280 230 L20 230 Z" fill="none" stroke="black" stroke-width="12"/>
            <path d="M70 230 L150 80 L180 150 L210 70 L230 230" fill="none" stroke="black" stroke-width="12" stroke-linejoin="round" stroke-linecap="round"/>
        </svg>
        <span class="brand-text">Admin Panel</span>
    </a>

    <nav class="nav flex-column flex-grow-1">
        <a class="nav-link {{ request()->is('dashboard*') ? 'active' : '' }}" href="/dashboard">
            <i class="ph-bold ph-squares-four"></i> Dashboard
        </a>

        <a class="nav-link {{ request()->is('employees*') ? 'active' : '' }}" href="/employees">
            <i class="ph-bold ph-users-three"></i> Employees
        </a>

        <a class="nav-link {{ request()->is('account*') ? 'active' : '' }}" href="/account">
            <i class="ph-bold ph-user-circle"></i> My Profile
        </a>
    </nav>

    <div class="sidebar-footer pt-3 border-top border-dark">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-logout w-100">
                <i class="ph-bold ph-power"></i> Logout
            </button>
        </form>
    </div>
</aside>

<main class="main-content">
    <header class="top-nav">
        <a href="{{ route('account') }}" class="profile-trigger">
            <span class="user-name d-none d-md-inline">{{ $user->name ?? 'Admin' }}</span>
            <div class="avatar-circle">
                @if($user && $user->photo)
                    <img src="{{ asset('uploads/'.$user->photo) }}" alt="Avatar" style="width:100%; height:100%; object-fit:cover;">
                @else
                    {{ strtoupper(substr($user->name ?? 'AD', 0, 2)) }}
                @endif
            </div>
        </a>
    </header>

    <div class="content-body">
        @yield('content')
    </div>
</main>

</body>
</html>