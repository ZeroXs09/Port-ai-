<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin | Adrian Tikta Aditya')</title>

    <!-- Tailwind CSS v3 CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                    },
                },
            },
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Shared CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="bg-[#F8FAFC] text-[#0F172A] antialiased min-h-screen">

    <!-- Admin Top Navigation -->
    <nav class="bg-white border-b border-[#E2E8F0] px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold tracking-wider uppercase text-[#0F172A]">
                    adrian.dev<span class="text-[#22C55E]">_</span>admin
                </a>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-xs font-semibold text-[#64748B] hover:text-[#22C55E] transition-colors">View Portfolio</a>
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-full bg-[#22C55E] text-white text-xs font-bold flex items-center justify-center">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="text-xs font-bold text-[#0F172A] hidden sm:inline">{{ Auth::user()->name }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-rose-500 hover:text-rose-600 transition-colors">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Admin Sub-navigation -->
    <div class="bg-white border-b border-[#E2E8F0] px-6">
        <div class="max-w-7xl mx-auto flex gap-6">
            <a href="{{ route('admin.dashboard') }}" class="py-3 text-xs font-bold border-b-2 transition-colors
                {{ request()->routeIs('admin.dashboard') ? 'border-[#22C55E] text-[#22C55E]' : 'border-transparent text-[#64748B] hover:text-[#22C55E]' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.users') }}" class="py-3 text-xs font-bold border-b-2 transition-colors
                {{ request()->routeIs('admin.users') ? 'border-[#22C55E] text-[#22C55E]' : 'border-transparent text-[#64748B] hover:text-[#22C55E]' }}">
                Users
            </a>
            <a href="{{ route('admin.messages') }}" class="py-3 text-xs font-bold border-b-2 transition-colors
                {{ request()->routeIs('admin.messages') ? 'border-[#22C55E] text-[#22C55E]' : 'border-transparent text-[#64748B] hover:text-[#22C55E]' }}">
                Messages
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <main class="py-8">
        @yield('content')
    </main>

</body>
</html>
