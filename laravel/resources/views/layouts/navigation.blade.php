<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="text-lg font-bold text-indigo-600">
                        {{ config('app.name', 'Sokrates') }}
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    <a href="{{ route('dashboard.index') }}"
                        class="text-gray-700 hover:text-indigo-600 px-3 py-2 text-sm font-medium {{ request()->is('dashboard') ? 'border-b-2 border-indigo-500' : '' }}">
                        Sokrates
                    </a>
                </div>
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ml-6 relative">
                <button id="userMenuButton" class="flex items-center text-sm font-medium text-gray-700 hover:text-indigo-600 focus:outline-none">
                    @if(Auth::check())
                        {{ Auth::user()->name }}
                    @else
                        <span class="text-gray-500 text-sm">Guest</span>
                    @endif

                    <svg class="ml-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="userMenuDropdown"
                    class="hidden absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg z-50">
                    @auth
                        {{-- <a href="{{ route('dashboard.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a> --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Login</a>
                        <a href="{{ route('register.form') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const btn = document.getElementById("userMenuButton");
        const dropdown = document.getElementById("userMenuDropdown");
        if (btn && dropdown) {
            btn.addEventListener("click", () => {
                dropdown.classList.toggle("hidden");
            });
        }
    });
</script>
