<nav class="bg-[#2563eb] px-6 py-4 flex justify-between items-center shadow-md">
    <div class="flex items-center gap-2">
        <span class="text-2xl">🎓</span>
        <a href="/" class="text-white text-2xl font-bold tracking-wide no-underline" style="text-decoration: none;">Quiz System</a>
    </div>
    <div class="flex items-center gap-4">
        @auth
            <a href="{{ url('/home') }}" class="px-4 py-2 font-semibold bg-white text-[#2563eb] hover:bg-gray-100 transition rounded-sm no-underline flex items-center gap-2">
                <span>🏠</span> Dashboard
            </a>
            <form method="POST" action="{{ route('logout') }}" class="m-0 p-0 inline">
                @csrf
                <button type="submit" class="px-4 py-2 font-semibold bg-red-500 text-white hover:bg-red-600 transition rounded-sm flex items-center gap-2 border-0 cursor-pointer">
                    <span>🚪</span> Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="px-4 py-2 font-semibold bg-white text-[#2563eb] hover:bg-gray-100 transition rounded-sm no-underline flex items-center gap-2">
                <span>➡</span> Login
            </a>
            <a href="{{ route('register') }}" class="px-4 py-2 font-semibold bg-[#facc15] text-black hover:bg-yellow-500 transition rounded-sm no-underline flex items-center gap-2">
                <span>👤</span> Register
            </a>
        @endauth
    </div>
</nav>
