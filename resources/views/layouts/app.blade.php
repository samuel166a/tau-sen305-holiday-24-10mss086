<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CampusPress') â€” CampusPress</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,500;0,6..72,600;0,6..72,700;1,6..72,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        paper: '#FAF9F6',
                        ink: '#1C1917',
                        muted: '#57534E',
                        hairline: '#E5E2DC',
                        forest: '#2D5A43',
                        'forest-dark': '#1F4030',
                    },
                    fontFamily: {
                        serif: ['Newsreader', 'Georgia', 'serif'],
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-paper text-ink font-sans antialiased min-h-screen flex flex-col">
    <header class="border-b border-hairline bg-paper sticky top-0 z-20">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('posts.index') }}" class="flex items-center gap-2.5 group">
                <svg class="w-5 h-5 text-ink" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                </svg>
                <span class="font-serif text-xl font-bold tracking-tight text-ink">CampusPress</span>
            </a>
            <nav class="flex items-center gap-5 text-sm">
                <a href="{{ route('posts.index') }}" class="text-muted hover:text-ink transition {{ request()->routeIs('posts.index') ? 'text-ink font-medium' : '' }}">Home</a>
                @auth
                    <a href="{{ route('posts.create') }}" class="text-muted hover:text-ink transition {{ request()->routeIs('posts.create') ? 'text-ink font-medium' : '' }}">Write Post</a>
                    <a href="{{ route('dashboard') }}" class="text-muted hover:text-ink transition {{ request()->routeIs('dashboard') ? 'text-ink font-medium' : '' }}">My Posts</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3.5 py-1.5 border border-hairline rounded-md text-ink hover:bg-stone-100 transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-muted hover:text-ink transition">Login</a>
                    <a href="{{ route('register') }}" class="px-3.5 py-1.5 border border-ink bg-ink text-paper rounded-md hover:bg-stone-800 transition">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('success'))
        <div class="max-w-5xl mx-auto w-full px-4 sm:px-6 mt-6">
            <div class="border border-forest/30 bg-forest/5 text-forest-dark px-4 py-3 rounded-md text-sm">{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="max-w-5xl mx-auto w-full px-4 sm:px-6 mt-6">
            <div class="border border-red-300 bg-red-50 text-red-800 px-4 py-3 rounded-md text-sm">{{ session('error') }}</div>
        </div>
    @endif

    <main class="flex-1 max-w-5xl mx-auto w-full px-4 sm:px-6 py-10">
        @yield('content')
    </main>

    <footer class="border-t border-hairline py-8 mt-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between text-xs text-muted gap-2">
            <p class="font-serif text-sm text-ink">CampusPress</p>
            <p>TAU-SEN 305 Multi-User Blog &amp; RESTful JWT Platform &middot; Built by Ewumi Samuel</p>
        </div>
    </footer>
</body>
</html>