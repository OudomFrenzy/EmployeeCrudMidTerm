<!-- Settings Dropdown -->
<div class="hidden sm:flex sm:items-center sm:ml-6">

    @php
        $user = Auth::user();
    @endphp

    @if($user)

        <!-- FULL CLICKABLE AREA -->
        <a href="{{ route('account') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">

            <!-- PHOTO -->
            <img 
                src="{{ $user->photo 
                    ? asset('uploads/'.$user->photo) 
                    : 'https://ui-avatars.com/api/?name='.urlencode($user->name) }}" 
                class="rounded-full border"
                width="34"
                height="34"
                alt="profile"
            >

            <div class="flex flex-col leading-tight">

                <!-- NAME -->
                <span class="font-semibold text-sm text-gray-700 dark:text-gray-200">
                    {{ $user->name }}
                </span>

                <!-- SMALL LABEL -->
                <span class="text-xs text-gray-400">
                    View Account
                </span>

            </div>

        </a>

        <!-- LOGOUT -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="text-sm text-red-500 hover:text-red-700 transition ml-3">
                Logout
            </button>
        </form>

    @endif

</div>