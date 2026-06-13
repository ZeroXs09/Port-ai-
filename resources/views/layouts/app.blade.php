<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon"
          href="{{ asset(setting('favicon_path', '/favicon.ico')) }}">

    <!-- SEO Meta Tags -->
    <title>{{ setting('website_name') }} | Portfolio</title>
    <meta name="description"
          content="{{ setting('website_description') }}">
    <meta name="keywords" content="Adrian Tikta Aditya, Student Developer, Frontend Developer, Backend Developer, Fullstack Developer, Laravel, Portfolio, Web Developer">
    <meta name="author" content="Adrian Tikta Aditya">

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

    <!-- Fonts: Inter & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Alpine.js for dropdowns -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <style>
:root {
    --primary-color: {{ setting('primary_color', '#22C55E') }};
}
body {
    font-family: 'Inter', sans-serif;
}
h1, h2, h3, h4, h5, h6, .font-heading {
    font-family: 'Outfit', sans-serif;
}
</style>
</head>

<body class="bg-[#F8FAFC] text-[#0F172A] selection:bg-[color:var(--primary-color)]/20 selection:text-[#16A34A] antialiased min-h-screen overflow-x-hidden relative">

    <!-- PRELOADER SCREEN -->
    <div id="preloader" class="fixed inset-0 bg-[#F8FAFC] z-[9999] flex flex-col items-center justify-center transition-all duration-700">
        <div class="flex flex-col items-center max-w-xs w-full px-6">
            <!-- Green Logo Animation -->
            <div class="relative mb-6 flex items-center justify-center">
                <div class="w-16 h-16 rounded-2xl border-2 border-[color:var(--primary-color)] flex items-center justify-center bg-white shadow-lg shadow-[color:var(--primary-color)]/10 animate-pulse">
                    <span class="text-xl font-bold text-[#0F172A] tracking-tighter">A<span class="text-[color:var(--primary-color)]">.</span>A</span>
                </div>
                <!-- Pulsing outer ring -->
                <div class="absolute -inset-2 rounded-3xl border border-[#4ADE80]/40 animate-ping opacity-75"></div>
            </div>

            <!-- Preloader title -->
            <h3 class="text-[#0F172A] font-semibold text-sm tracking-widest uppercase mb-1">Adrian Tikta</h3>
            <p class="text-[#64748B] text-xs mb-8">Loading Creative Canvas...</p>

            <!-- Progress bar container -->
            <div class="w-full h-1 bg-[#E2E8F0] rounded-full overflow-hidden relative mb-2">
                <div id="preloader-progress" class="h-full bg-gradient-to-r from-[color:var(--primary-color)] to-[#4ADE80] w-0 transition-all duration-100 ease-out"></div>
            </div>
            <!-- Percentage text -->
            <div class="flex justify-between w-full text-[10px] font-mono text-[#64748B]">
                <span>INITIALIZING</span>
                <span id="preloader-percent">0%</span>
            </div>
        </div>
    </div>

    <!-- INTERACTIVE BACKGROUND EFFECTS -->
    <!-- HTML5 Canvas for particles -->
    <canvas id="bg-canvas" class="fixed inset-0 w-full h-full pointer-events-none z-0"></canvas>

    <!-- Ambient blurred background circles / gradient blobs -->
    <div class="fixed top-[-10%] left-[-10%] w-[50vw] h-[50vw] max-w-[600px] max-h-[600px] bg-[#4ADE80]/10 rounded-full blur-[120px] pointer-events-none z-0 animate-blob"></div>
    <div class="fixed bottom-[-10%] right-[-10%] w-[50vw] h-[50vw] max-w-[600px] max-h-[600px] bg-[color:var(--primary-color)]/5 rounded-full blur-[150px] pointer-events-none z-0 animate-blob animation-delay-4000"></div>
    <div class="fixed top-[40%] right-[10%] w-[30vw] h-[30vw] max-w-[400px] max-h-[400px] bg-[color:var(--primary-color)]/8 rounded-full blur-[100px] pointer-events-none z-0 animate-blob animation-delay-2000"></div>

    <!-- Layout wrapper for page transitions -->
    <div id="page-content" class="relative z-10 transition-opacity duration-500 opacity-0">
        @yield('content')
    </div>

    <script src="{{ asset('js/app.js') }}"></script>

</body>

</html>
