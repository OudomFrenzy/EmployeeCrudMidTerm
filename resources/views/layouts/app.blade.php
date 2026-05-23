<header class="bg-white dark:bg-gray-800 shadow top-nav">
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 d-flex align-items-center justify-content-end">

        @php
            $user = auth()->user();
        @endphp

        @if($user)
            <!-- CLICKABLE PROFILE -->
            <a href="{{ route('account') }}" class="d-flex align-items-center gap-2 text-decoration-none">

                <!-- PROFILE PHOTO -->
                <img 
                    src="{{ $user->photo 
                        ? asset('uploads/'.$user->photo) 
                        : 'https://ui-avatars.com/api/?name='.urlencode($user->name) }}" 
                    class="rounded-circle border" 
                    width="35" 
                    height="35"
                    alt="{{ $user->name }}"
                >

                <!-- NAME -->
                <span class="text-muted small dark:text-gray-400">
                    Hello, {{ $user->name }}
                </span>

            </a>
        @endif

    </div>
</header>