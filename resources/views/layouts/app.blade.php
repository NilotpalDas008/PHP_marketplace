<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Marketplace</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">
<nav class="bg-gradient-to-r from-teal-700 to-teal-900 text-white shadow-md">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <a class="text-xl font-bold tracking-tight text-white hover:text-teal-100 transition" href="{{ route('home') }}">
                Marketplace
            </a>

            <div class="hidden md:flex items-center gap-3">
                @auth
                    <a class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-amber-400 text-slate-900 hover:bg-amber-300 transition shadow-sm"
                       href="{{ route('listings.create') }}">Add Listing</a>
                    <a class="px-3.5 py-2 rounded-lg text-sm font-medium text-white border border-white/30 hover:bg-white/10 transition"
                       href="{{ route('listings.mine') }}">My Listings</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="px-3.5 py-2 rounded-lg text-sm font-medium text-white border border-white/30 hover:bg-white/10 transition cursor-pointer">
                            Logout
                        </button>
                    </form>
                @else
                    <a class="px-3.5 py-2 rounded-lg text-sm font-medium text-white border border-white/30 hover:bg-white/10 transition"
                       href="{{ route('login') }}">Login</a>
                    <a class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-white text-teal-800 hover:bg-teal-50 transition shadow-sm"
                       href="{{ route('register') }}">Register</a>
                @endauth
            </div>

            <button id="mobile-menu-btn" type="button" aria-expanded="false" aria-controls="mobile-menu"
                    class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/50">
                <span class="sr-only">Open main menu</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden md:hidden border-t border-teal-600/40 pt-3 pb-4 space-y-2">
            @auth
                <a class="block px-3.5 py-2 rounded-lg text-sm font-semibold bg-amber-400 text-slate-900 hover:bg-amber-300 transition text-center"
                   href="{{ route('listings.create') }}">Add Listing</a>
                <a class="block px-3.5 py-2 rounded-lg text-sm font-medium text-white border border-white/30 hover:bg-white/10 transition text-center"
                   href="{{ route('listings.mine') }}">My Listings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full px-3.5 py-2 rounded-lg text-sm font-medium text-white border border-white/30 hover:bg-white/10 transition cursor-pointer">
                        Logout
                    </button>
                </form>
            @else
                <a class="block px-3.5 py-2 rounded-lg text-sm font-medium text-white border border-white/30 hover:bg-white/10 transition text-center"
                   href="{{ route('login') }}">Login</a>
                <a class="block px-3.5 py-2 rounded-lg text-sm font-semibold bg-white text-teal-800 hover:bg-teal-50 transition text-center"
                   href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>
</nav>

<main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if (session('status'))
        <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700 space-y-1">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    @yield('content')
</main>

<footer class="bg-slate-900 text-slate-400 text-center text-xs py-4 mt-auto">
    Marketplace
</footer>

<script>
document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
    const menu = document.getElementById('mobile-menu');
    const isHidden = menu.classList.toggle('hidden');
    this.setAttribute('aria-expanded', String(!isHidden));
});
</script>
</body>
</html>
