<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Management Panel</title>

    <!-- Inter Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #ffffff;
            color: #000000;
            overflow: hidden; 
            height: 100vh;
        }
        .main-border {
            border: 1px solid #000000;
        }
    </style>
</head>

<body class="flex items-center justify-center p-4 md:p-8">

    <!-- Single Main Container -->
    <div class="main-border w-full max-w-5xl h-full flex flex-col relative">
        
        <!-- Header / Nav -->
        <header class="flex items-center justify-between px-6 py-4 border-b border-black">
            <div class="font-bold tracking-tighter text-lg uppercase">Employee Panel</div>
            <div class="flex gap-6 text-xs font-bold uppercase tracking-widest">
                @auth
                    <a href="{{ url('/dashboard') }}" class="hover:underline">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:underline">Login</a>
                @endauth
            </div>
        </header>

        <!-- Main Content (Centered) -->
        <main class="flex-grow flex flex-col items-center justify-center text-center px-6">
            <div class="mb-4 text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">
                Administrative Control Unit
            </div>
            
            <h1 class="text-4xl md:text-6xl font-bold tracking-tighter mb-10 leading-none uppercase">
                Employee <br>Management Panel
            </h1>

            <div class="flex gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-10 py-3 bg-black text-white text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition">
                        Open Panel
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-10 py-3 bg-black text-white text-xs font-bold uppercase tracking-widest hover:bg-gray-800 transition">
                        Admin Login
                    </a>
                @endauth
            </div>
        </main>

        <!-- Footer -->
        <footer class="flex items-center justify-between px-6 py-4 border-t border-black text-[10px] font-bold uppercase tracking-widest text-gray-400">
            <div>&copy; {{ date('Y') }} — EMPLOYEE MANAGEMENT SYSTEM</div>
            <div class="hidden sm:block">OUDOM SOEUN</div>
            <div>STATUS: <span class="text-black">ACTIVE</span></div>
        </footer>

    </div>

</body>
</html>