@extends('layouts.app')

@section('title', 'Adrian Tikta Aditya | Portfolio')

@section('content')

    <!-- LOGO POJOK KIRI ATAS -->
    <div class="fixed top-6 left-6 z-50">
        <a href="#hero" class="block transition-transform hover:scale-105 duration-200">
            @if(setting('logo_path') && file_exists(public_path(setting('logo_path'))))
                <img src="{{ asset(setting('logo_path')) }}" alt="{{ setting('website_name') }}"
                    class="h-8 w-auto rounded-lg shadow-sm">
            @else
                <div
                    class="flex items-center gap-1 bg-white/80 backdrop-blur-sm border border-[#E2E8F0] rounded-full px-4 py-2 shadow-sm">
                    <span class="text-sm font-bold tracking-wider uppercase text-[#0F172A]">adrian<span
                            class="text-[color:var(--primary-color)]">.</span>dev</span>
                </div>
            @endif
        </a>
    </div>

    <!-- FLOATING CENTERED NAVBAR -->
    <div id="navbar-container" class="fixed top-6 left-0 w-full px-6 z-50 flex justify-center transition-all duration-300">
        <nav id="navbar"
            class="w-auto max-w-full bg-white/80 backdrop-blur-xl border border-[#E2E8F0] rounded-full px-6 py-2 shadow-sm flex items-center justify-center gap-2 transition-all duration-300">

            <!-- Home Link -->
            <a href="#hero"
                class="nav-link active group flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold tracking-wide text-[#64748B] hover:text-[color:var(--primary-color)] transition-all duration-300 hover:bg-[color:var(--primary-color)]/5">
                <span class="arrow-indicator text-[color:var(--primary-color)] font-bold text-sm leading-none">➝
                </span>
                <span>Home</span>
            </a>


            <!-- About Link -->
            <a href="#about"
                class="nav-link group flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold tracking-wide text-[#64748B] hover:text-[color:var(--primary-color)] transition-all duration-300 hover:bg-[color:var(--primary-color)]/5">
                <span class="arrow-indicator text-[color:var(--primary-color)] font-bold text-sm leading-none">➝
                </span>
                <span>About</span>
            </a>

            <!-- Projects Link -->
            <a href="#projects"
                class="nav-link group flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold tracking-wide text-[#64748B] hover:text-[color:var(--primary-color)] transition-all duration-300 hover:bg-[color:var(--primary-color)]/5">
                <span class="arrow-indicator text-[color:var(--primary-color)] font-bold text-sm leading-none">➝
                </span>
                <span>Projects</span>
            </a>

            <!-- Education -->
            <a href="#education"
                class="nav-link group flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold tracking-wide text-[#64748B] hover:text-[color:var(--primary-color)] transition-all duration-300 hover:bg-[color:var(--primary-color)]/5">
                <span class="arrow-indicator text-[color:var(--primary-color)] font-bold text-sm leading-none">➝
                </span>
                <span>Education</span>
            </a>

            <!-- Contact Link -->
            <a href="#contact"
                class="nav-link group flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold tracking-wide text-[#64748B] hover:text-[color:var(--primary-color)] transition-all duration-300 hover:bg-[color:var(--primary-color)]/5">
                <span class="arrow-indicator text-[color:var(--primary-color)] font-bold text-sm leading-none">➝
                </span>
                <span>Contact</span>
            </a>

            <!-- Divider -->
            <span class="w-[1px] h-4 bg-[#E2E8F0] mx-1"></span>

            <!-- Auth-aware right side -->
            @guest
                <a href="{{ route('login') }}"
                    class="nav-link group flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold tracking-wide text-[#64748B] hover:text-[color:var(--primary-color)] transition-all duration-300 hover:bg-[color:var(--primary-color)]/5">
                    <span>Login</span>
                </a>
            @endguest

            @auth
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false"
                        class="flex items-center gap-2 px-3 py-1.5 rounded-full hover:bg-slate-100 transition-colors">
                        <div
                            class="w-7 h-7 rounded-full bg-[color:var(--primary-color)] text-white text-xs font-bold flex items-center justify-center">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <span class="text-xs font-bold text-[#0F172A] hidden sm:inline">{{ Auth::user()->name }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="w-3.5 h-3.5 text-[#64748B] transition-transform"
                            :class="open ? 'rotate-180' : ''">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>
                    <div x-show="open" x-transition
                        class="absolute right-0 mt-2 w-56 bg-white rounded-2xl border border-[#E2E8F0] shadow-xl py-2 z-50">
                        <div class="px-4 py-2 border-b border-[#E2E8F0]">
                            <p class="text-xs font-bold text-[#0F172A]">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-[#64748B]">{{ Auth::user()->email }}</p>
                            <span
                                class="inline-block mt-1 text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full {{ Auth::user()->role === 'admin' ? 'bg-[color:var(--primary-color)]/10 text-[#16A34A]' : 'bg-slate-100 text-[#64748B]' }}">
                                {{ Auth::user()->role }}
                            </span>
                        </div>
                        <a href="{{ route('profile') }}"
                            class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-[#0F172A] hover:bg-slate-50 hover:text-[color:var(--primary-color)] transition-colors">Profile</a>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                                class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-[#0F172A] hover:bg-slate-50 hover:text-[color:var(--primary-color)] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" class="w-4 h-4 text-[#64748B]">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 20.25 13.5V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                </svg>
                                Admin Dashboard
                            </a>
                            <a href="{{ route('admin.settings') }}"
                                class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-[#0F172A] hover:bg-slate-50 hover:text-[color:var(--primary-color)] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" class="w-4 h-4 text-[#64748B]">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.175 1.059c.66.254 1.274.595 1.826 1.008l1.01-.353c.52-.182 1.095.028 1.365.502l.546.958c.27.474.18 1.075-.216 1.447l-.79.74c.033.318.05.64.05.966s-.017.648-.05.966l.79.74c.396.372.486.973.216 1.447l-.546.958c-.27.474-.845.684-1.365.502l-1.01-.353a7.48 7.48 0 01-1.826 1.008l-.175 1.059c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.02-.398-1.11-.94L10.34 18.3a7.48 7.48 0 01-1.826-1.008l-1.01.353c-.52.182-1.095-.028-1.365-.502l-.546-.958a1.11 1.11 0 01.216-1.447l.79-.74A10.06 10.06 0 016.545 12c0-.326.017-.648.05-.966l-.79-.74a1.11 1.11 0 01-.216-1.447l.546-.958c.27-.474.845-.684 1.365-.502l1.01.353a7.48 7.48 0 011.826-1.008l.175-1.059ZM12 15a3 3 0 100-6 3 3 0 000 6Z" />
                                </svg>
                                Website Settings
                            </a>
                            <a href="{{ route('admin.projects.index') }}"
                                class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-[#0F172A] hover:bg-slate-50 hover:text-[color:var(--primary-color)] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-[#64748B]">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 9.75L16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M6 20.25h12A2.25 2.25 0 0020.25 18V6A2.25 2.25 0 0018 3.75H6A2.25 2.25 0 003.75 6v12A2.25 2.25 0 006 20.25Z" />
                                </svg>
                                Manage Projects
                            </a>
                            <a href="{{ route('admin.education.index') }}"
                                class="flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-[#0F172A] hover:bg-slate-50 hover:text-[color:var(--primary-color)] transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-[#64748B]">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.62 48.62 0 0112 20.9c4.956 0 9.31-1.766 12.74-4.663-.046-2.148-.21-4.269-.49-6.347m-17.99 0L12 3.013l7.99 4.318m-15.98 0a48.536 48.536 0 00-.68 2.817m15.98-2.817c.022.312.045.624.067.935m-2.2 3.078c0 1.414-1.032 2.56-2.3 2.56s-2.3-1.146-2.3-2.56" />
                                </svg>
                                Manage Education
                            </a>
                        @endif
                        <div class="border-t border-[#E2E8F0] mt-2 pt-2">
                            <form action="{{ route('logout') }}" method="POST" class="w-full">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left flex items-center gap-2 px-4 py-2.5 text-xs font-semibold text-rose-500 hover:bg-rose-50 transition-colors">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth

            <!-- Mobile Hamburger Toggle (w-10 h-10, h-[2.5px] lines) -->
            <button id="mobile-menu-toggle"
                class="md:hidden flex flex-col justify-center items-center w-10 h-10 rounded-full hover:bg-slate-100 transition-colors ml-1 focus:outline-none"
                aria-label="Toggle Menu">
                <span
                    class="hamburger-line w-4 h-[2.5px] bg-[#0F172A] rounded-full transition-transform duration-300 mb-1.5"></span>
                <span
                    class="hamburger-line w-4 h-[2.5px] bg-[#0F172A] rounded-full transition-transform duration-300"></span>
            </button>
        </nav>
    </div>
    <div id="mobile-menu"
        class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-md opacity-0 pointer-events-none transition-all duration-300 flex justify-end">
        <div
            class="w-80 max-w-[80vw] h-full bg-white p-8 shadow-2xl flex flex-col justify-between transform translate-x-full transition-transform duration-300 ease-out">
            <div class="space-y-8">
                <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-5">
                    @if(setting('logo_path') && file_exists(public_path(setting('logo_path'))))
                        <img src="{{ asset(setting('logo_path')) }}" alt="Logo" class="h-6 w-auto">
                    @else
                        <span class="text-sm font-bold tracking-wider uppercase text-[#0F172A]">
                            adrian.dev
                            <span class="text-[color:var(--primary-color)]">_</span>
                        </span>
                    @endif
                    <button id="mobile-menu-close"
                        class="w-10 h-10 rounded-full border border-[#E2E8F0] flex items-center justify-center hover:bg-slate-50 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="w-4 h-4 text-[#64748B]">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                @auth
                    <div class="flex items-center gap-3 bg-slate-50 p-4 rounded-2xl">
                        <div
                            class="w-10 h-10 rounded-full bg-[color:var(--primary-color)] text-white text-sm font-bold flex items-center justify-center">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs font-bold text-[#0F172A]">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-[#64748B]">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                @endauth

                <div class="flex flex-col gap-1">
                    <a href="#hero"
                        class="mobile-nav-link text-base font-semibold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors py-3 flex items-center justify-between">
                        <span>Home</span>
                        <span class="mobile-arrow text-[color:var(--primary-color)] text-lg opacity-0">←</span>
                    </a>
                    <a href="#about"
                        class="mobile-nav-link text-base font-semibold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors py-3 flex items-center justify-between">
                        <span>About</span>
                        <span class="mobile-arrow text-[color:var(--primary-color)] text-lg opacity-0">←</span>
                    </a>
                    <a href="#projects"
                        class="mobile-nav-link text-base font-semibold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors py-3 flex items-center justify-between">
                        <span>Projects</span>
                        <span class="mobile-arrow text-[color:var(--primary-color)] text-lg opacity-0">←</span>
                    </a>
                    <a href="#contact"
                        class="mobile-nav-link text-base font-semibold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors py-3 flex items-center justify-between">
                        <span>Contact</span>
                        <span class="mobile-arrow text-[color:var(--primary-color)] text-lg opacity-0">←</span>
                    </a>
                </div>

                <div class="border-t border-[#E2E8F0] pt-4">
                    @auth
                        <a href="{{ route('profile') }}"
                            class="mobile-nav-link text-sm font-semibold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors py-3 flex items-center justify-between">
                            <span>Profile</span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-4 h-4 text-[#64748B]">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}"
                                class="mobile-nav-link text-sm font-semibold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors py-3 flex items-center justify-between">
                                <span>Admin Dashboard</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" class="w-4 h-4 text-[#64748B]">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25A2.25 2.25 0 012.25 15.75V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 0120.25 13.5V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                </svg>
                            </a>
                            <a href="{{ route('admin.settings') }}"
                                class="mobile-nav-link text-sm font-semibold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors py-3 flex items-center justify-between">
                                <span>Website Settings</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" class="w-4 h-4 text-[#64748B]">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.175 1.059c.66.254 1.274.595 1.826 1.008l1.01-.353c.52-.182 1.095.028 1.365.502l.546.958c.27.474.18 1.075-.216 1.447l-.79.74c.033.318.05.64.05.966s-.017.648-.05.966l.79.74c.396.372.486.973.216 1.447l-.546.958c-.27.474-.845.684-1.365.502l-1.01-.353a7.48 7.48 0 01-1.826 1.008l-.175 1.059c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.02-.398-1.11-.94L10.34 18.3a7.48 7.48 0 01-1.826-1.008l-1.01.353c-.52.182-1.095-.028-1.365-.502l-.546-.958a1.11 1.11 0 01.216-1.447l.79-.74A10.06 10.06 0 016.545 12c0-.326.017-.648.05-.966l-.79-.74a1.11 1.11 0 01-.216-1.447l.546-.958c.27-.474.845-.684 1.365-.502l1.01.353a7.48 7.48 0 011.826-1.008l.175-1.059ZM12 15a3 3 0 100-6 3 3 0 000 6Z" />
                                </svg>
                            </a>
                            <a href="{{ route('admin.projects.index') }}"
                                class="mobile-nav-link text-sm font-semibold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors py-3 flex items-center justify-between">
                                <span>Manage Projects</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" class="w-4 h-4 text-[#64748B]">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 9.75L16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M6 20.25h12A2.25 2.25 0 0020.25 18V6A2.25 2.25 0 0018 3.75H6A2.25 2.25 0 003.75 6v12A2.25 2.25 0 006 20.25Z" />
                                </svg>
                            </a>
                            <a href="{{ route('admin.education.index') }}"
                                class="mobile-nav-link text-sm font-semibold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors py-3 flex items-center justify-between">
                                <span>Manage Education</span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" class="w-4 h-4 text-[#64748B]">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.62 48.62 0 0112 20.9c4.956 0 9.31-1.766 12.74-4.663-.046-2.148-.21-4.269-.49-6.347m-17.99 0L12 3.013l7.99 4.318m-15.98 0a48.536 48.536 0 00-.68 2.817m15.98-2.817c.022.312.045.624.067.935m-2.2 3.078c0 1.414-1.032 2.56-2.3 2.56s-2.3-1.146-2.3-2.56" />
                                </svg>
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="mt-2">
                            @csrf
                            <button type="submit"
                                class="w-full text-left text-sm font-semibold text-rose-500 hover:text-rose-600 py-3 transition-colors">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="mobile-nav-link text-sm font-semibold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors py-3">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
            <div class="text-[11px] font-mono text-[#64748B]">
                © 2026 Adrian Tikta Aditya
            </div>
        </div>
    </div>

    <!-- HERO SECTION -->
    <section id="hero" class="min-h-screen flex items-center pt-24 md:pt-12 px-6 relative overflow-hidden z-10">
        <div class="max-w-7xl mx-auto w-full grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <!-- Left Side Details -->
            <div class="space-y-6 max-w-xl text-left order-2 lg:order-1 animate-fadeUp">

                <!-- Status Badge -->
                <div
                    class="inline-flex items-center gap-2 bg-[color:var(--primary-color)]/10 border border-[color:var(--primary-color)]/20 text-[#16A34A] text-xs font-semibold tracking-wider uppercase px-3.5 py-1.5 rounded-full shadow-xs">
                    <span class="relative flex h-2 w-2">
                        <span
                            class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[color:var(--primary-color)] opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-[color:var(--primary-color)]"></span>
                    </span>
                    <span>Active for Collaboration & Internships</span>
                </div>

                <div class="space-y-2">
                    <p class="text-xs font-bold tracking-widest text-[color:var(--primary-color)] uppercase">Hello, I'm</p>
                    <h1
                        class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-[#0F172A] leading-[1.08]">
                        ADRIAN TIKTA <br class="hidden sm:inline">ADITYA
                    </h1>
                </div>

                <div class="space-y-4">
                    <p class="text-lg font-semibold text-[#0F172A] leading-normal">
                        Student Developer passionate about coding, web development, and building modern digital experiences.
                    </p>
                    <p class="text-sm text-[#64748B] leading-relaxed">
                        I love creating responsive websites, learning new technologies, and developing solutions that solve
                        real-world problems. Specialize in writing modular, performance-driven web engines and sleek
                        interfaces.
                    </p>
                </div>

                <!-- Call to Action Buttons -->
                <div class="flex flex-wrap gap-4 pt-3">
                    <a href="#projects"
                        class="group relative inline-flex items-center gap-2.5 bg-gradient-to-r from-[color:var(--primary-color)] to-[#16A34A] text-white font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-md shadow-[color:var(--primary-color)]/15 hover:shadow-lg hover:shadow-[color:var(--primary-color)]/25 transition-all duration-300 hover:scale-[1.02] active:scale-95">
                        <span>View Portfolio</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor"
                            class="w-4 h-4 transform group-hover:translate-x-0.5 transition-transform duration-300">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a href="#contact"
                        class="group inline-flex items-center gap-2.5 bg-white text-[#0F172A] border border-[#E2E8F0] font-semibold text-xs uppercase tracking-wider px-6 py-3 rounded-full shadow-xs hover:border-[color:var(--primary-color)]/40 hover:text-[color:var(--primary-color)] transition-all duration-300 hover:scale-[1.02] active:scale-95">
                        <span>Contact Me</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor"
                            class="w-4 h-4 text-[#64748B] group-hover:text-[color:var(--primary-color)] transform group-hover:translate-x-0.5 transition-transform">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Right Side Animated Illustration (with mt-8 on tablets/mobile) -->
            <div
                class="order-1 lg:order-2 flex justify-center items-center relative select-none animate-fadeIn mt-8 lg:mt-0">
                <!-- Outer background glow halo -->
                <div class="absolute w-72 h-72 md:w-96 md:h-96 rounded-full bg-[#4ADE80]/10 blur-[60px] animate-pulse">
                </div>

                <!-- Dashboard/Browser Mockup Illustration -->
                <div
                    class="relative w-full max-w-[460px] bg-white border border-[#E2E8F0] rounded-2xl shadow-2xl p-4 md:p-5 transform hover:scale-[1.02] hover:-rotate-1 transition-all duration-500 animate-float">

                    <!-- Header Browser Controls -->
                    <div class="flex items-center justify-between border-b border-[#E2E8F0] pb-3 mb-4">
                        <div class="flex gap-1.5">
                            <div class="relative cursor-pointer group" id="profile-photo-trigger">

                                <img src="{{ asset(setting('profile_photo_path', '/storage/settings/profile-default.jpg')) }}"
                                    alt="Profile"
                                    class="w-6 h-6 rounded-full object-cover border border-white/30 shadow-sm hover:scale-105 transition-transform duration-200">

                            </div>
                        </div>
                        <div
                            class="bg-[#F8FAFC] border border-[#E2E8F0] text-[10px] font-mono text-[#64748B] px-4 py-1.5 rounded-full w-56 text-center select-all truncate">
                            Adrian.com/workspace
                        </div>
                        <div class="w-10"></div>
                    </div>

                    <!-- Code block content (increased min-height to min-h-[260px]) -->
                    <div
                        class="font-mono text-xs text-left bg-slate-900 text-slate-300 p-4 rounded-xl shadow-inner overflow-hidden relative min-h-[260px]">
                        <!-- Subtle line numbers -->
                        <div
                            class="absolute left-2.5 top-4 text-slate-600 select-none text-[11px] leading-relaxed text-right w-4">
                            1<br>2<br>3<br>4<br>5<br>6<br>7<br>8<br>9
                        </div>
                        <div class="pl-6 space-y-1.5 text-[11px] md:text-xs">
                            <p class="text-[#64748B]">// Adrian Tikta Aditya Profile</p>
                            <p><span class="text-emerald-400">const</span> developer = {</p>
                            <p class="pl-4">name: <span class="text-amber-300">'Adrian Tikta Aditya'</span>,</p>
                            <p class="pl-4">role: <span class="text-amber-300">'Software Programming Student'</span>,</p>
                            <p class="pl-4">skills: [<span class="text-[#4ADE80]">'Laravel'</span>, <span
                                    class="text-[#4ADE80]">'Vite'</span>, <span class="text-[#4ADE80]">'Tailwind'</span>],
                            </p>
                            <p class="pl-4">passion: <span class="text-amber-300">'Building Software'</span>,</p>
                            <p class="pl-4">status: <span class="text-emerald-400">true</span></p>
                            <p>};</p>
                            <p class="text-emerald-400">developer.buildAwesomeApps();</p>
                        </div>

                        <!-- Mini Floating HUD Element -->
                        <div
                            class="absolute bottom-3 right-3 bg-white/10 backdrop-blur-md border border-white/20 p-2.5 rounded-lg text-[9px] flex items-center gap-2 text-white animate-pulse">
                            <span class="w-1.5 h-1.5 rounded-full bg-[color:var(--primary-color)]"></span>
                            <span>Engine Running</span>
                        </div>
                    </div>

                    <!-- Additional dashboard stats overlay (increased md:gap-4) -->
                    <div class="grid grid-cols-3 gap-3 md:gap-4 mt-4">
                        <div class="border border-[#E2E8F0] p-2.5 rounded-xl text-center bg-[#F8FAFC]">
                            <span class="block text-xs font-semibold text-[#64748B]">Projects</span>
                            <span class="text-base font-bold text-[#0F172A]">4+</span>
                        </div>
                        <div class="border border-[#E2E8F0] p-2.5 rounded-xl text-center bg-[#F8FAFC]">
                            <span class="block text-xs font-semibold text-[#64748B]">Commits</span>
                            <span class="text-base font-bold text-[color:var(--primary-color)]">12</span>
                        </div>
                        <div class="border border-[#E2E8F0] p-2.5 rounded-xl text-center bg-[#F8FAFC]">
                            <span class="block text-xs font-semibold text-[#64748B]">Experience</span>
                            <span class="text-base font-bold text-[#0F172A]">Student</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="py-24 px-6 relative z-10 scroll-mt-16">
        <div class="max-w-7xl mx-auto">

            <!-- Section Header -->
            <div class="text-center mb-16 space-y-2 max-w-lg mx-auto">
                <span
                    class="text-xs font-bold uppercase tracking-widest text-[color:var(--primary-color)] bg-[color:var(--primary-color)]/10 px-3.5 py-1.5 rounded-full">01
                    / Introduction</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0F172A] tracking-tight">About Me</h2>
                <p class="text-sm text-[#64748B] leading-relaxed">
                    A quick peek into my engineering values, path, and aspirations as a developer.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Left Details cards -->
                <div class="lg:col-span-7 space-y-6">
                    <div
                        class="bg-white border border-[#E2E8F0] p-6.5 md:p-8 rounded-3xl shadow-sm hover:shadow-md transition-shadow duration-300 space-y-4">
                        <div class="flex items-center gap-3">
                            <span
                                class="w-7 h-7 rounded-lg bg-[color:var(--primary-color)]/10 flex items-center justify-center text-[color:var(--primary-color)]">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 3.546 5.974 5.974 0 01-2.133-1A3.75 3.75 0 0012 18z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                </svg>
                            </span>
                            <h3 class="text-lg font-bold text-[#0F172A]">My Coding Passion</h3>
                        </div>
                        <p class="text-sm text-[#64748B] leading-relaxed">
                            Programming is not just writing lines of code to me; it's a structural art form. As an RPL
                            student developer, I enjoy solving complex logic puzzles, building systems backend databases,
                            and crafting accessible frontends.
                        </p>
                        <p class="text-sm text-[#64748B] leading-relaxed">
                            Whether working with database queries in Laravel, styling components using Tailwind CSS, or
                            engineering states in Javascript, I focus on building cleanly documented, clean architectures.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="bg-white border border-[#E2E8F0] p-6 rounded-2xl shadow-sm space-y-2">
                            <span class="text-xs font-bold text-[color:var(--primary-color)]">CORE VALUE</span>
                            <h4 class="font-bold text-[#0F172A] text-sm">Continuous Learning</h4>
                            <p class="text-xs text-[#64748B] leading-relaxed">
                                I allocate significant time weekly to read documentation, try fresh libraries, and optimize
                                project code.
                            </p>
                        </div>
                        <div class="bg-white border border-[#E2E8F0] p-6 rounded-2xl shadow-sm space-y-2">
                            <span class="text-xs font-bold text-[color:var(--primary-color)]">LONG-TERM PATH</span>
                            <h4 class="font-bold text-[#0F172A] text-sm">Build Own Software,Website Or Games</h4>
                            <p class="text-xs text-[#64748B] leading-relaxed">
                                Building production-grade servers and sleek user client interfaces using Laravel, API
                                gateways, and Javascript. And Some C#
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Timeline Card -->
                <div class="lg:col-span-5 bg-white border border-[#E2E8F0] p-6.5 md:p-8 rounded-3xl shadow-sm">
                    <h3 class="text-lg font-bold text-[#0F172A] mb-6">Brief Timeline</h3>
                    <div class="relative pl-6 space-y-8 education-timeline">
                        <!-- Connecting vertical line -->
                        <div
                            class="absolute left-[7px] top-1 bottom-1 w-[2px] bg-[#E2E8F0] timeline-progress-line overflow-hidden">
                            <div
                                class="w-full h-0 bg-[color:var(--primary-color)] timeline-progress-fill transition-all duration-100">
                            </div>
                        </div>

                        <!-- Timeline Point 1 -->
                        <div class="relative timeline-node opacity-0 translate-x-2 transition-all duration-500">
                            <!-- Glowing dot -->
                            <div
                                class="absolute -left-[23px] top-1.5 w-3.5 h-3.5 rounded-full border-2 border-[color:var(--primary-color)] bg-white z-10 flex items-center justify-center">
                                <div
                                    class="w-1.5 h-1.5 rounded-full bg-[color:var(--primary-color)] opacity-0 timeline-dot-active transition-all">
                                </div>
                            </div>
                            <span
                                class="text-[10px] font-bold text-[color:var(--primary-color)] tracking-wider uppercase">Current</span>
                            <h4 class="font-bold text-[#0F172A] text-sm mt-0.5">SMK Student (Software Engineering)</h4>
                            <p class="text-xs text-[#64748B] mt-1 leading-relaxed">
                                Focus on Software Architecture, web systems development, databases, and core software
                                structures.
                            </p>
                        </div>

                        <!-- Timeline Point 2 -->
                        <div class="relative timeline-node opacity-0 translate-x-2 transition-all duration-500">
                            <div
                                class="absolute -left-[23px] top-1.5 w-3.5 h-3.5 rounded-full border-2 border-slate-300 bg-white z-10 flex items-center justify-center">
                                <div
                                    class="w-1.5 h-1.5 rounded-full bg-[color:var(--primary-color)] opacity-0 timeline-dot-active transition-all">
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-[#64748B] tracking-wider uppercase">2024 - 2025</span>
                            <h4 class="font-bold text-[#0F172A] text-sm mt-0.5">Software Development Learning Journey</h4>
                            <p class="text-xs text-[#64748B] mt-1 leading-relaxed">
                                Learned arithmetical scripting, HTML structure, modern CSS styles layout, Laravel, database
                                relationships, and repository management via Git.
                            </p>
                        </div>

                        <!-- Timeline Point 3 -->
                        <div class="relative timeline-node opacity-0 translate-x-2 transition-all duration-500">
                            <div
                                class="absolute -left-[23px] top-1.5 w-3.5 h-3.5 rounded-full border-2 border-slate-300 bg-white z-10 flex items-center justify-center">
                                <div
                                    class="w-1.5 h-1.5 rounded-full bg-[color:var(--primary-color)] opacity-0 timeline-dot-active transition-all">
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-[#64748B] tracking-wider uppercase">2023</span>
                            <h4 class="font-bold text-[#0F172A] text-sm mt-0.5">Initial Coding Exposure</h4>
                            <p class="text-xs text-[#64748B] mt-1 leading-relaxed">
                                Started creating static layouts and basic algorithms. Discovered core excitement for
                                programming.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SKILLS SECTION -->
    <section id="skills"
        class="py-24 px-6 relative z-10 bg-white/30 backdrop-blur-xs border-y border-[#E2E8F0] scroll-mt-16">
        <div class="max-w-7xl mx-auto">

            <!-- Section Header -->
            <div class="text-center mb-16 space-y-2 max-w-lg mx-auto">
                <span
                    class="text-xs font-bold uppercase tracking-widest text-[color:var(--primary-color)] bg-[color:var(--primary-color)]/10 px-3.5 py-1.5 rounded-full">02
                    / Capabilities</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0F172A] tracking-tight">Technical Skills</h2>
                <p class="text-sm text-[#64748B] leading-relaxed">
                    A curated selection of languages, databases, web tools, and methodologies I work with.
                </p>
            </div>

            <!-- Skills Cards Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 skill-cards-grid">

                <!-- HTML -->
                <!-- HTML5 -->
                <div
                    class="skill-card bg-white border border-[#E2E8F0] p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm transition-all duration-300 opacity-0 translate-y-6">
                    <div class="w-12 h-12 mb-3 flex items-center justify-center text-[#E34F26]">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M1.5 0h21l-1.9 21.2L12 24l-8.6-2.8L1.5 0zm4 4l.3 3.5h9.4L15 10H5.8l.3 3.5h8.6l-.4 4-4.3 1.2-4.3-1.2-.3-3H2.8l.5 6 8.7 2.4 8.7-2.4.8-9.5.1-1.5.2-2.5H5.5z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#0F172A]">HTML5</span>
                </div>

                <!-- CSS3 -->
                <div
                    class="skill-card bg-white border border-[#E2E8F0] p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm transition-all duration-300 opacity-0 translate-y-6">
                    <div class="w-12 h-12 mb-3 flex items-center justify-center text-[#1572B6]">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M1.5 0h21l-1.9 21.2L12 24l-8.6-2.8L1.5 0zm4 4l.3 3.5h9.4L15 10H5.8l.3 3.5h8.6l-.4 4-4.3 1.2-4.3-1.2-.3-3H2.8l.5 6 8.7 2.4 8.7-2.4.8-9.5.1-1.5.2-2.5H5.5z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#0F172A]">CSS3</span>
                </div>

                <!-- JavaScript -->
                <div
                    class="skill-card bg-white border border-[#E2E8F0] p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm transition-all duration-300 opacity-0 translate-y-6">
                    <div class="w-12 h-12 mb-3 flex items-center justify-center text-[#F7DF1E]">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M0 0h24v24H0V0zm22.034 18.062c-.08-.446-.222-.844-.43-1.2-.33-.524-.826-.957-1.487-1.3-.374-.183-.872-.34-1.492-.47l-1.127-.236c-.463-.097-.79-.19-.977-.282-.19-.092-.332-.2-.424-.325-.093-.125-.14-.284-.14-.476 0-.212.064-.388.192-.53.13-.14.31-.248.544-.32.23-.072.505-.108.825-.108.413 0 .747.106 1.002.318.254.212.433.518.537.918l2.9-.6c-.207-.826-.64-1.48-1.3-1.964-.657-.482-1.52-.724-2.59-.724-1.03 0-1.88.225-2.553.676-.67.45-1.173 1.045-1.51 1.782-.334.737-.5 1.545-.5 2.424 0 .976.162 1.77.487 2.38.326.61.8 1.077 1.423 1.4.624.326 1.393.57 2.31.73l1.13.238c.61.125.103.225.267.297.165.072.31.172.435.3.125.126.188.293.188.5 0 .268-.086.486-.258.654-.17.168-.415.285-.733.35-.318.066-.69.1-1.115.1-.643 0-1.16-.135-1.554-.405-.393-.27-.674-.68-.84-1.23l-2.82.68c.28 1.13.88 1.98 1.8 2.56 1 .58 2.25.87 3.75.87 1.13 0 2.11-.21 2.93-.63.81-.42 1.42-1.02 1.84-1.8.42-.78.63-1.68.63-2.7 0-1-.19-1.87-.57-2.61z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#0F172A]">JavaScript</span>
                </div>

                <!-- PHP -->
                <div
                    class="skill-card bg-white border border-[#E2E8F0] p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm transition-all duration-300 opacity-0 translate-y-6">
                    <div class="w-12 h-12 mb-3 flex items-center justify-center text-[#777BB4]">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 0C5.372 0 0 5.372 0 12s5.372 12 12 12 12-5.372 12-12S18.628 0 12 0zm5.66 16.035c-.452.795-1.171 1.344-2.157 1.647-.986.302-2.261.454-3.824.454-1.282 0-2.31-.082-3.084-.247-.775-.165-1.365-.4-1.77-.704a2.222 2.222 0 0 1-.776-1.107 4.148 4.148 0 0 1-.097-1.247c.07-1.077.388-1.996.953-2.759.566-.762 1.312-1.317 2.24-1.666.927-.348 2.03-.523 3.308-.523.978 0 1.782.072 2.412.217.63.144 1.118.354 1.464.63.346.275.568.618.665 1.028a3.176 3.176 0 0 1-.059 1.472c-.114.653-.357 1.258-.729 1.816-.372.557-.866 1.054-1.482 1.492-.617.438-1.353.799-2.21 1.084-.856.284-1.815.426-2.877.426-.263 0-.528-.009-.795-.027-.267-.018-.466-.046-.597-.083a.627.627 0 0 1-.41-.336c-.079-.17-.07-.384.025-.64a1.86 1.86 0 0 1 .494-.658c.28-.242.664-.363 1.152-.363.351 0 .736.037 1.154.11a7.126 7.126 0 0 0 1.272.109c.795 0 1.472-.11 2.032-.332.56-.221.995-.53 1.305-.928.31-.397.493-.854.55-1.37a2.5 2.5 0 0 0-.175-1.279c-.198-.444-.575-.769-1.132-.975-.556-.206-1.32-.309-2.29-.309-1.054 0-1.916.143-2.587.428-.671.286-1.155.679-1.452 1.18-.297.5-.429 1.102-.397 1.805a2.532 2.532 0 0 0 .524 1.492c.343.418.917.627 1.724.627.243 0 .5-.018.773-.054s.517-.091.733-.164a.829.829 0 0 1 .632.064c.174.1.287.262.338.487.05.225.016.48-.104.764a2.235 2.235 0 0 1-.61.768 3.522 3.522 0 0 1-1.298.571 6.551 6.551 0 0 1-1.745.196c-1.314 0-2.32-.262-3.016-.786-.696-.525-1.042-1.286-1.037-2.285.006-1.205.398-2.232 1.176-3.08.777-.848 1.854-1.474 3.23-1.879 1.376-.405 2.977-.607 4.802-.607 1.636 0 2.966.176 3.99.527 1.023.351 1.766.862 2.227 1.534.46.671.642 1.488.544 2.45a5.526 5.526 0 0 1-.66 2.193z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#0F172A]">PHP</span>
                </div>

                <!-- Laravel -->
                <div
                    class="skill-card bg-white border border-[#E2E8F0] p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm transition-all duration-300 opacity-0 translate-y-6">
                    <div class="w-12 h-12 mb-3 flex items-center justify-center text-[#FF2D20]">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M21.2 15c.3 0 .5-.1.7-.3.2-.2.3-.5.3-.7V6c0-.3-.1-.5-.3-.7-.2-.2-.5-.3-.7-.3H8.8c-.3 0-.5.1-.7.3-.2.2-.3.5-.3.7v3H4.8c-.3 0-.5.1-.7.3-.2.2-.3.5-.3.7v8c0 .3.1.5.3.7.2.2.5.3.7.3h12.4c.3 0 .5-.1.7-.3.2-.2.3-.5.3-.7v-3h3zm-4.4-4V7h3.4v3.3h-3.4zm0 4.7V12h3.4v2.7h-3.4zM4.8 11.7H8.2v3H4.8v-3zm0 4.7h3.4v2.7H4.8v-2.7zm4.4-4.7H16v2.7H9.2v-2.7zm0 4.7H16v2.7H9.2v-2.7zm0-9.4H16V10H9.2V7z" />
                            <path
                                d="M24 6c0-1.7-1.3-3-3-3h-4.3c-.6 0-1.1.2-1.5.6l-3.3 3.3c-.4.4-.9.6-1.5.6H4c-1.7 0-3 1.3-3 3v4.3c0 .6.2 1.1.6 1.5l3.3 3.3c.4.4.6.9.6 1.5V21c0 1.7 1.3 3 3 3h4.3c.6 0 1.1-.2 1.5-.6l3.3-3.3c.4-.4.9-.6 1.5-.6H20c1.7 0 3-1.3 3-3V6zM8.8 4h12.4c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2h-3.4v2.7c0 1.1-.9 2-2 2H8.8c-1.1 0-2-.9-2-2v-2.7H3.4c-1.1 0-2-.9-2-2V8.8c0-1.1.9-2 2-2h3.4V4.8c0-1.1.9-2 2-2z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#0F172A]">Laravel</span>
                </div>

                <!-- MySQL -->
                <div
                    class="skill-card bg-white border border-[#E2E8F0] p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm transition-all duration-300 opacity-0 translate-y-6">
                    <div class="w-12 h-12 mb-3 flex items-center justify-center text-[#4479A1]">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12.002 0C7.14 0 3.311 1.956 3.311 4.79c0 1.328.847 2.378 2.279 3.09-.59.208-1.127.473-1.602.784C1.636 10.203.402 11.706.402 13.385c0 3.42 5.093 5.86 11.597 5.86 6.505 0 11.599-2.44 11.599-5.86 0-1.68-1.234-3.182-3.586-4.721-.476-.312-1.013-.576-1.604-.784 1.432-.712 2.279-1.762 2.279-3.09C17.091 1.956 12.863 0 12.002 0zm0 .783c4.103 0 7.842 1.638 7.842 4.007 0 2.37-3.739 4.009-7.842 4.009S4.16 7.16 4.16 4.79c0-2.37 3.739-4.007 7.842-4.007zm0 8.798c6.062 0 10.816 2.054 10.816 4.804 0 2.75-4.754 4.804-10.816 4.804S1.186 17.135 1.186 14.385c0-2.75 4.754-4.804 10.816-4.804z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#0F172A]">MySQL</span>
                </div>

                <!-- Git -->
                <div
                    class="skill-card bg-white border border-[#E2E8F0] p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm transition-all duration-300 opacity-0 translate-y-6">
                    <div class="w-12 h-12 mb-3 flex items-center justify-center text-[#F05032]">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M23.384 11.41L12.59.616a1.686 1.686 0 00-2.387 0L9.05 1.77l3.418 3.419a3.29 3.29 0 014.28 4.281l3.414 3.414a3.292 3.292 0 011.222-1.474zM10.203 9.05a3.29 3.29 0 01-4.28-4.28L2.508 8.185a1.688 1.688 0 000 2.387l10.794 10.794a1.687 1.687 0 002.387 0l2.531-2.531a3.29 3.29 0 01-4.28-4.28l-3.737-3.736v.231z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#0F172A]">Git</span>
                </div>

                <!-- GitHub -->
                <div
                    class="skill-card bg-white border border-[#E2E8F0] p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm transition-all duration-300 opacity-0 translate-y-6">
                    <div class="w-12 h-12 mb-3 flex items-center justify-center text-[#181717]">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#0F172A]">GitHub</span>
                </div>

                <div
                    class="skill-card bg-white border border-[#E2E8F0] p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm transition-all duration-300 opacity-0 translate-y-6">
                    <div class="w-12 h-12 mb-3 flex items-center justify-center text-[#7952B3]">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm4.27 15.688c0 1.037-.41 1.848-1.233 2.433-.822.585-2.023.878-3.6.878H7.31V5h4.129c1.472 0 2.58.269 3.323.807.743.538 1.115 1.309 1.115 2.312 0 1.144-.54 1.939-1.623 2.383 1.348.377 2.021 1.298 2.021 2.763v.423zM9.467 6.993v3.428h1.666c.642 0 1.11-.1 1.403-.3.292-.201.439-.553.439-1.056 0-.472-.144-.812-.433-1.02-.29-.208-.767-.312-1.43-.312H9.467zm0 5.334v3.918h1.86c.692 0 1.205-.119 1.536-.358.331-.239.497-.648.497-1.226 0-.528-.168-.92-.503-1.176-.336-.256-.864-.384-1.583-.384h-1.81z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#0F172A]">Bootstrap</span>
                </div>

                <!-- Tailwind CSS -->
                <div
                    class="skill-card bg-white border border-[#E2E8F0] p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm transition-all duration-300 opacity-0 translate-y-6">
                    <div class="w-12 h-12 mb-3 flex items-center justify-center text-[#06B6D4]">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 6.002C12 6.002 9.4 9 6.4 9c-3 0-5.4-2.4-5.4-5.4C1 1.6 3.4-.8 6.4-.8c2.4 0 4.6 1.6 5.2 4 .6-2.4 2.8-4 5.2-4 3 0 5.4 2.4 5.4 5.4 0 3.6-2.4 6-5.4 6-3 0-5.6-2.998-5.6-2.998zm0 11.996c0 0-2.6 2.998-5.6 2.998-3 0-5.4-2.4-5.4-5.4C1 11.996 3.4 9.6 6.4 9.6c2.4 0 4.6 1.6 5.2 4 .6-2.4 2.8-4 5.2-4 3 0 5.4 2.4 5.4 5.4 0 3.6-2.4 6-5.4 6-3 0-5.6-2.998-5.6-2.998z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#0F172A]">Tailwind CSS</span>
                </div>

                <!-- Figma -->
                <div
                    class="skill-card bg-white border border-[#E2E8F0] p-5 rounded-xl flex flex-col items-center justify-center text-center shadow-sm transition-all duration-300 opacity-0 translate-y-6">
                    <div class="w-12 h-12 mb-3 flex items-center justify-center text-[#F24E1E]">
                        <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 24c3.313 0 6-2.683 6-6V12h-6v6c0 3.317 2.687 6 6 6zM6 18c0 3.317 2.687 6 6 6V18H6zM6 6c0 3.317 2.687 6 6 6V6H6zm6 6c0-3.317-2.687-6-6-6v12h6V12zm6-6c0 3.317-2.687 6-6 6h6V6z" />
                        </svg>
                    </div>
                    <span class="text-xs font-bold text-[#0F172A]">Figma</span>
                </div>

            </div>
        </div>
    </section>

    <!-- PROJECTS SECTION -->
    <section id="projects" class="py-24 px-6 relative z-10 scroll-mt-16">
        <div class="max-w-7xl mx-auto">

            <!-- Section Header -->
            <div class="text-center mb-16 space-y-2 max-w-lg mx-auto">
                <span
                    class="text-xs font-bold uppercase tracking-widest text-[color:var(--primary-color)] bg-[color:var(--primary-color)]/10 px-3.5 py-1.5 rounded-full">03
                    / Works</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0F172A] tracking-tight ">Featured Projects</h2>
                <p class="text-sm text-[#64748B] leading-relaxed">
                    A clean showcase of functional application suites, game configurations, and frameworks.
                </p>
            </div>

            <!-- Responsive Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 project-grid">
                @if($projects->isEmpty())
                    <div class="col-span-full">
                        <div
                            class="project-card bg-white border border-[#E2E8F0] rounded-3xl overflow-hidden shadow-sm h-full flex flex-col justify-between opacity-0 translate-y-8">
                            <div class="relative h-52 bg-[#F8FAFC] border-b border-[#E2E8F0] overflow-hidden flex items-center justify-center p-6">
                                <div
                                    class="w-full h-full bg-slate-900 border border-[#E2E8F0]/30 rounded-xl overflow-hidden shadow-md flex flex-col relative">
                                    <div
                                        class="bg-slate-800 px-3 py-1.5 flex items-center gap-1.5 text-[8px] font-mono text-slate-400 select-none">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[color:var(--primary-color)]"></span>
                                        <span>Projects</span>
                                    </div>
                                    <div class="flex-1 flex flex-col items-center justify-center p-4 text-center font-mono">
                                        <span class="text-[color:var(--primary-color)] text-xs font-bold mb-1">Portfolio</span>
                                        <span class="text-[9px] text-slate-500">Database-driven project showcase</span>
                                    </div>
                                </div>
                            </div>
                            <div class="p-6 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span
                                        class="bg-[color:var(--primary-color)]/10 text-[#16A34A] text-[10px] font-bold px-2.5 py-1 rounded-md border border-[color:var(--primary-color)]/15 tracking-wide uppercase">No
                                        Projects</span>
                                    <span class="text-xs text-[#64748B] font-mono">2026</span>
                                </div>
                                <h3 class="text-base font-bold text-[#0F172A]">No projects available yet.</h3>
                                <p class="text-xs text-[#64748B] leading-relaxed">
                                    Add your first project from the admin panel and it will appear here automatically.
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    @foreach($projects as $project)
                        @php
                            $projectAccentClasses = [
                                'text-[color:var(--primary-color)]' => 'bg-[color:var(--primary-color)]/20 border-[color:var(--primary-color)]',
                                'text-indigo-400' => 'bg-indigo-500/20 border-indigo-400/60',
                                'text-sky-400' => 'bg-sky-500/20 border-sky-400/60',
                                'text-amber-400' => 'bg-amber-500/20 border-amber-400/60',
                                'text-rose-400' => 'bg-rose-500/20 border-rose-400/60',
                                'text-violet-400' => 'bg-violet-500/20 border-violet-400/60',
                            ];
                            $projectAccentText = array_keys($projectAccentClasses)[$loop->index % count($projectAccentClasses)];
                            $projectAccentBox = $projectAccentClasses[$projectAccentText];
                        @endphp
                        <div
                            class="project-card group bg-white border border-[#E2E8F0] rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:shadow-[#0F172A]/5 hover:border-[color:var(--primary-color)]/30 transition-all duration-500 h-full flex flex-col justify-between opacity-0 translate-y-8">
                            <div>
                                <div
                                    class="relative h-52 bg-[#F8FAFC] border-b border-[#E2E8F0] overflow-hidden flex items-center justify-center p-6">
                                    <div
                                        class="w-full h-full bg-slate-900 border border-[#E2E8F0]/30 rounded-xl overflow-hidden shadow-md flex flex-col relative group-hover:scale-[1.03] transition-transform duration-500">
                                        <div
                                            class="bg-slate-800 px-3 py-1.5 flex items-center gap-1.5 text-[8px] font-mono text-slate-400 select-none">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $projectAccentText === 'text-[color:var(--primary-color)]' ? 'bg-[color:var(--primary-color)]' : str_replace('text-', 'bg-', $projectAccentText) }}"></span>
                                            <span>{{ Str::limit($project->name, 22) }}</span>
                                        </div>
                                        <div class="flex-1 flex flex-col items-center justify-center p-4 text-center font-mono">
                                            <span class="{{ $projectAccentText }} text-xs font-bold mb-1">{{ Str::limit($project->category, 18) }}</span>
                                            <span class="text-[9px] text-slate-500">{{ $project->year }}</span>
                                            <span
                                                class="mt-3 w-4 h-4 rounded-full {{ $projectAccentBox }} border flex items-center justify-center">
                                                <span
                                                    class="w-1.5 h-1.5 rounded-full {{ $projectAccentText === 'text-[color:var(--primary-color)]' ? 'bg-[color:var(--primary-color)]' : str_replace('text-', 'bg-', $projectAccentText) }} animate-ping"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="p-6 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span
                                            class="bg-[color:var(--primary-color)]/10 text-[#16A34A] text-[10px] font-bold px-2.5 py-1 rounded-md border border-[color:var(--primary-color)]/15 tracking-wide uppercase">{{ strtoupper($project->category) }}</span>
                                        <span class="text-xs text-[#64748B] font-mono">{{ $project->year }}</span>
                                    </div>
                                    <h3
                                        class="text-base font-bold text-[#0F172A] group-hover:text-[color:var(--primary-color)] transition-colors">
                                        {{ $project->name }}</h3>
                                    <p class="text-xs text-[#64748B] leading-relaxed">
                                        {{ Str::limit($project->description ?? '', 100) }}
                                    </p>
                                </div>
                            </div>

                            <div class="p-6 border-t border-[#E2E8F0] bg-[#F8FAFC] flex items-center justify-between">
                                <div class="flex flex-wrap gap-2">
                                    @foreach(explode(',', $project->tech_stack ?? '') as $tech)
                                        @php($tech = trim($tech))
                                        @if($tech !== '')
                                            <span
                                                class="text-[10px] font-mono font-semibold text-[#64748B] bg-[#F1F5F9] border border-[#E2E8F0] px-2 py-0.5 rounded-md">{{ $tech }}</span>
                                        @endif
                                    @endforeach
                                </div>
                                <a href="#"
                                    class="group/btn text-xs font-bold text-[#0F172A] hover:text-[color:var(--primary-color)] flex items-center gap-1 transition-all">
                                    <span>Explore</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                                        stroke="currentColor"
                                        class="w-3.5 h-3.5 transform group-hover/btn:translate-x-0.5 transition-transform">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- EDUCATION SECTION -->
    <section id="education"
        class="py-24 px-6 relative z-10 bg-white/20 backdrop-blur-xs border-t border-[#E2E8F0] scroll-mt-16">
        <div class="max-w-7xl mx-auto">

            <!-- Section Header -->
            <div class="text-center mb-16 space-y-2 max-w-lg mx-auto">
                <span
                    class="text-xs font-bold uppercase tracking-widest text-[color:var(--primary-color)] bg-[color:var(--primary-color)]/10 px-3.5 py-1.5 rounded-full">04
                    / Background</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0F172A] tracking-tight">Education And Experience</h2>
                <p class="text-sm text-[#64748B] leading-relaxed">
                    Formal schooling milestones combined with practical programming experience.
                </p>
            </div>

            @if($educations->isEmpty())
                <div class="relative max-w-3xl mx-auto">
                    <div
                        class="bg-white border border-[#E2E8F0] p-7 rounded-xl shadow-xs text-center hover:border-[color:var(--primary-color)]/30 transition-all duration-300">
                        <span class="text-[10px] font-mono font-bold text-[color:var(--primary-color)] block mb-1">No Records</span>
                        <h3 class="text-base font-bold text-[#0F172A]">No education records available.</h3>
                        <p class="text-xs text-[#64748B] mt-2 leading-relaxed">
                            Add education records from the admin panel and they will appear here automatically.
                        </p>
                    </div>
                </div>
            @else
                <!-- Education Timeline Layout -->
                <div class="relative max-w-3xl mx-auto education-section-timeline pl-6 md:pl-0">
                    <!-- Center vertical line -->
                    <div
                        class="absolute left-[7px] md:left-1/2 top-0 bottom-0 w-[2px] bg-[#E2E8F0] overflow-hidden timeline-main-track">
                        <div class="w-full h-0 bg-[color:var(--primary-color)] timeline-main-fill transition-all duration-150">
                        </div>
                    </div>

                    @foreach($educations as $education)
                        <div
                            class="relative grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-16 mb-12 timeline-item opacity-0 translate-y-6 transition-all duration-700">
                            @if($loop->index % 2 === 0)
                                <div class="md:col-start-2 pl-4 md:pl-0">
                                    <div
                                        class="bg-white border border-[#E2E8F0] p-7 rounded-xl shadow-xs relative hover:border-[color:var(--primary-color)]/30 transition-all duration-300">
                                        <div
                                            class="absolute -left-[32px] md:-left-[46px] top-7.5 w-3.5 h-3.5 rounded-full border-2 border-[color:var(--primary-color)] bg-white z-10 flex items-center justify-center">
                                            <div
                                                class="w-1.5 h-1.5 rounded-full bg-[color:var(--primary-color)] opacity-0 bullet-dot transition-all">
                                            </div>
                                        </div>
                                        <span class="text-[10px] font-mono font-bold text-[color:var(--primary-color)] block mb-1">{{ $education->year }}</span>
                                        <h3 class="text-base font-bold text-[#0F172A]">{{ $education->title }}</h3>
                                        <p class="text-xs text-[#64748B] mt-2 leading-relaxed">
                                            {{ $education->description }}
                                        </p>
                                    </div>
                                </div>
                            @else
                                <div class="md:col-start-1 md:text-right pr-4 md:pr-0">
                                    <div
                                        class="bg-white border border-[#E2E8F0] p-7 rounded-xl shadow-xs relative hover:border-[color:var(--primary-color)]/30 transition-all duration-300">
                                        <div
                                            class="absolute -left-[32px] md:hidden top-7.5 w-3.5 h-3.5 rounded-full border-2 border-[color:var(--primary-color)] bg-white z-10 flex items-center justify-center">
                                            <div
                                                class="w-1.5 h-1.5 rounded-full bg-[color:var(--primary-color)] opacity-0 bullet-dot transition-all">
                                            </div>
                                        </div>
                                        <div
                                            class="hidden md:flex absolute -right-[46px] top-7.5 w-3.5 h-3.5 rounded-full border-2 border-[color:var(--primary-color)] bg-white z-10 items-center justify-center">
                                            <div
                                                class="w-1.5 h-1.5 rounded-full bg-[color:var(--primary-color)] opacity-0 bullet-dot transition-all">
                                            </div>
                                        </div>
                                        <span class="text-[10px] font-mono font-bold text-[color:var(--primary-color)] block mb-1">{{ $education->year }}</span>
                                        <h3 class="text-base font-bold text-[#0F172A]">{{ $education->title }}</h3>
                                        <p class="text-xs text-[#64748B] mt-2 leading-relaxed">
                                            {{ $education->description }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="py-24 px-6 relative z-10 scroll-mt-16">
        <div class="max-w-7xl mx-auto">

            <!-- Section Header -->
            <div class="text-center mb-16 space-y-2 max-w-lg mx-auto">
                <span
                    class="text-xs font-bold uppercase tracking-widest text-[color:var(--primary-color)] bg-[color:var(--primary-color)]/10 px-3.5 py-1.5 rounded-full">05
                    / Connection</span>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0F172A] tracking-tight">Get In Touch</h2>
                <p class="text-sm text-[#64748B] leading-relaxed">
                    Have an internship opportunity, project discussion, or just want to say hi? Reach out!
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch max-w-5xl mx-auto">

                <!-- Left: Contact Information Cards -->
                <div class="lg:col-span-5 flex flex-col justify-between gap-4">

                    <!-- Email Card -->
                    <div
                        class="bg-white border border-[#E2E8F0] p-6 rounded-2xl shadow-xs hover:border-[color:var(--primary-color)]/30 transition-all duration-300 flex items-center gap-4">
                        <div
                            class="w-11 h-11 rounded-xl bg-[color:var(--primary-color)]/10 border border-[color:var(--primary-color)]/20 flex items-center justify-center text-[color:var(--primary-color)] flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25H4.5A2.25 2.25 0 012.25 17.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5H4.5a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <span class="block text-[10px] font-mono text-[#64748B] tracking-wide uppercase">Email</span>
                            <a href="mailto:adriantiktaaditya@gmail.com"
                                class="text-sm font-bold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors break-all">adriantiktaaditya@gmail.com</a>
                        </div>
                    </div>

                    <!-- Phone Card -->
                    <div
                        class="bg-white border border-[#E2E8F0] p-6 rounded-2xl shadow-xs hover:border-[color:var(--primary-color)]/30 transition-all duration-300 flex items-center gap-4">
                        <div
                            class="w-11 h-11 rounded-xl bg-[color:var(--primary-color)]/10 border border-[color:var(--primary-color)]/20 flex items-center justify-center text-[color:var(--primary-color)] flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.824-1.47-5.112-3.758-6.58-6.58l1.293-.97c.362-.271.527-.733.417-1.173L6.763 2.852c-.125-.501-.575-.852-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <span class="block text-[10px] font-mono text-[#64748B] tracking-wide uppercase">Phone</span>
                            <a href="tel:+6281284028135"
                                class="text-sm font-bold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors">+62
                                812 8402
                                8135</a>
                        </div>
                    </div>

                    <!-- GitHub Card -->
                    <div
                        class="bg-white border border-[#E2E8F0] p-6 rounded-2xl shadow-xs hover:border-[color:var(--primary-color)]/30 transition-all duration-300 flex items-center gap-4">
                        <div
                            class="w-11 h-11 rounded-xl bg-[color:var(--primary-color)]/10 border border-[color:var(--primary-color)]/20 flex items-center justify-center text-[color:var(--primary-color)] flex-shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <span class="block text-[10px] font-mono text-[#64748B] tracking-wide uppercase">GitHub</span>
                            <a href="https://github.com/ZeroXs09" target="_blank" rel="noopener"
                                class="text-sm font-bold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors">github.com/ZeroXs09</a>
                        </div>
                    </div>

                    <!-- LinkedIn Card -->
                    <div
                        class="bg-white border border-[#E2E8F0] p-6 rounded-2xl shadow-xs hover:border-[color:var(--primary-color)]/30 transition-all duration-300 flex items-center gap-4">
                        <div
                            class="w-11 h-11 rounded-xl bg-[color:var(--primary-color)]/10 border border-[color:var(--primary-color)]/20 flex items-center justify-center text-[color:var(--primary-color)] flex-shrink-0">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                            </svg>
                        </div>
                        <div class="text-left">
                            <span class="block text-[10px] font-mono text-[#64748B] tracking-wide uppercase">LinkedIn</span>
                            <a href="https://linkedin.com/in/adriantiktaaditya" target="_blank" rel="noopener"
                                class="text-sm font-bold text-[#0F172A] hover:text-[color:var(--primary-color)] transition-colors">linkedin.com/in/adriantiktaaditya</a>
                        </div>
                    </div>

                </div>

                <!-- Right: Animated Contact Form Card -->
                <div
                    class="lg:col-span-7 bg-white border border-[#E2E8F0] p-8 md:p-10 rounded-3xl shadow-sm flex flex-col justify-between relative overflow-hidden">

                    <!-- Success Overlay (raised z-index to z-30) -->
                    <div id="contact-success-overlay"
                        class="absolute inset-0 bg-white z-30 flex flex-col items-center justify-center p-8 text-center opacity-0 pointer-events-none transition-all duration-500">
                        <div
                            class="w-16 h-16 rounded-full bg-[color:var(--primary-color)]/10 border border-[color:var(--primary-color)]/20 flex items-center justify-center text-[color:var(--primary-color)] mb-4 animate-bounce">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3"
                                stroke="currentColor" class="w-7 h-7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-[#0F172A] mb-2">Message Sent!</h3>
                        <p id="contact-success-msg" class="text-xs text-[#64748B] max-w-sm leading-relaxed mb-6">
                            Thank you! Your message has been received successfully. Adrian will get back to you shortly.
                        </p>
                        <button id="contact-reset-btn"
                            class="text-xs font-bold text-[color:var(--primary-color)] hover:underline underline-offset-4 cursor-pointer">
                            Send another message
                        </button>
                    </div>

                    <!-- Contact Form -->
                    <form id="contact-form" action="{{ route('contact.submit') }}" method="POST" class="space-y-6 text-left"
                        novalidate>
                        @csrf

                        <!-- Form Row -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-xs font-semibold text-[#0F172A] mb-1.5 ml-1">Full
                                    Name</label>
                                <input type="text" name="name" id="name" required placeholder="John Doe"
                                    class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10">
                                <span id="error-name" class="error-msg text-[11px] text-rose-500 mt-1 hidden"></span>
                            </div>
                            <div>
                                <label for="contact-email"
                                    class="block text-xs font-semibold text-[#0F172A] mb-1.5 ml-1">Email Address</label>
                                <input type="email" name="email" id="contact-email" required placeholder="john@company.com"
                                    class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10">
                                <span id="error-email" class="error-msg text-[11px] text-rose-500 mt-1 hidden"></span>
                            </div>
                        </div>

                        <div>
                            <label for="message"
                                class="block text-xs font-semibold text-[#0F172A] mb-1.5 ml-1">Message</label>
                            <textarea name="message" id="message" rows="5" required
                                placeholder="Hello Adrian, we would love to discuss a developer internship opportunity..."
                                class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10 resize-none"></textarea>
                            <span id="error-message" class="error-msg text-[11px] text-rose-500 mt-1 hidden"></span>
                        </div>

                        <div class="pt-2">
                            <!-- Submit button with gradient, glow, ripple triggers -->
                            <button type="submit" id="contact-submit-btn"
                                class="group relative w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-gradient-to-r from-[color:var(--primary-color)] to-[#16A34A] text-white font-semibold text-xs uppercase tracking-wider py-3.5 px-8 rounded-full shadow-lg shadow-[color:var(--primary-color)]/15 hover:shadow-xl hover:shadow-[color:var(--primary-color)]/25 transition-all duration-300 hover:scale-[1.02] active:scale-95 cursor-pointer">
                                <svg id="contact-spinner" class="animate-spin -ml-1 mr-1.5 h-4 w-4 text-white hidden"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <span id="contact-btn-text">Send Message</span>
                                <svg id="contact-send-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"
                                    class="w-4 h-4 transform group-hover:translate-x-0.5 transition-transform duration-300">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <div id="profile-photo-modal" class="fixed inset-0 z-[100] hidden">
        <div id="profile-photo-overlay" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>
        <div class="relative min-h-full flex items-center justify-center px-6 py-10">
            <div class="w-full max-w-md bg-white rounded-3xl border border-[#E2E8F0] shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-[#E2E8F0]">
                    <h3 class="text-base font-bold text-[#0F172A]">Profile Preview</h3>
                    <button id="profile-photo-close"
                        class="w-9 h-9 rounded-full bg-slate-50 hover:bg-slate-100 flex items-center justify-center transition-colors"
                        aria-label="Close profile modal">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                            stroke="currentColor" class="w-5 h-5 text-[#64748B]">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="flex border-b border-[#E2E8F0]">
                    <button type="button" data-profile-tab="photo"
                        class="profile-photo-tab flex-1 px-4 py-3 text-xs font-bold uppercase tracking-wider text-[#16A34A] border-b-2 border-[color:var(--primary-color)]">Photo</button>
                    <button type="button" data-profile-tab="bio"
                        class="profile-photo-tab flex-1 px-4 py-3 text-xs font-bold uppercase tracking-wider text-[#64748B] border-b-2 border-transparent hover:text-[color:var(--primary-color)]">Bio</button>
                </div>
                <div class="p-6">
                    <div id="profile-photo-panel" class="profile-photo-panel">
                        <div class="aspect-square rounded-3xl overflow-hidden border border-[#E2E8F0] bg-[#F8FAFC]">
                            @if(setting('profile_photo_path') && file_exists(public_path(setting('profile_photo_path'))))
                                <img src="{{ asset(setting('profile_photo_path')) }}" alt="Profile Preview"
                                    class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs font-bold text-[#64748B]">No
                                    profile photo available</div>
                            @endif
                        </div>
                    </div>
                    <div id="profile-bio-panel" class="profile-photo-panel hidden">
                        <p class="text-sm leading-relaxed text-[#0F172A]">
                            {{ setting('short_bio', 'Student Developer passionate about coding, web development, and building modern digital experiences.') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CHATBOT WIDGET -->
    <div id="chatbot-container" class="fixed bottom-6 right-6 z-50">
        <!-- Tombol floating -->
        <button id="chatbot-toggle"
            class="w-14 h-14 rounded-full bg-gradient-to-r from-[color:var(--primary-color)] to-[#16A34A] text-white shadow-lg hover:scale-110 transition-transform flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                class="w-7 h-7">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" />
            </svg>
        </button>

        <!-- Jendela chat (hidden by default) -->
        <div id="chat-window"
            class="absolute bottom-20 right-0 w-96 bg-white rounded-2xl shadow-2xl border border-[#E2E8F0] overflow-hidden hidden flex flex-col transition-all duration-300">
            <!-- Header -->
            <div
                class="bg-gradient-to-r from-[color:var(--primary-color)] to-[#16A34A] px-4 py-3 text-white font-semibold flex justify-between items-center">
                <span>🗲 AI Assistant</span>
                <button id="chat-close" class="text-white/80 hover:text-white text-xl leading-none">&times;</button>
            </div>
            <!-- Area pesan -->
            <div id="chat-messages" class="h-96 overflow-y-auto p-4 space-y-3 bg-gray-50">
                <div class="text-center text-xs text-[#64748B] py-2">
                    Halo! 👋 Tanyakan tentang Adrian, proyek, pendidikan, atau kontak.
                </div>
            </div>
            <!-- Input area -->
            <div class="border-t border-[#E2E8F0] p-3 flex gap-2 bg-white">
                <input type="text" id="chat-input" placeholder="Ketik pertanyaan..."
                    class="flex-1 px-3 py-2 border border-[#E2E8F0] rounded-xl text-sm focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-1 focus:ring-[color:var(--primary-color)]">
                <button id="chat-send"
                    class="px-4 py-2 bg-[color:var(--primary-color)] text-white rounded-xl text-sm font-semibold hover:opacity-90 transition">
                    Kirim
                </button>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chatUrl = "{{ route('chat.send') }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "{{ csrf_token() }}";
            const toggleBtn = document.getElementById('chatbot-toggle');
            const chatWindow = document.getElementById('chat-window');
            const closeBtn = document.getElementById('chat-close');
            const sendBtn = document.getElementById('chat-send');
            const input = document.getElementById('chat-input');
            const messagesDiv = document.getElementById('chat-messages');

            function openChat() {
                chatWindow.classList.remove('hidden');
                chatWindow.classList.add('flex');
            }

            function closeChat() {
                chatWindow.classList.add('hidden');
                chatWindow.classList.remove('flex');
            }

            toggleBtn.addEventListener('click', openChat);
            closeBtn.addEventListener('click', closeChat);

            function addMessage(role, text) {
                const messageDiv = document.createElement('div');
                messageDiv.className = role === 'user' ? 'text-right mb-2' : 'text-left mb-2';
                const bubbleClass = role === 'user'
                    ? 'bg-[color:var(--primary-color)] text-white'
                    : 'bg-gray-50 border border-[#E2E8F0] text-[#0F172A]';
                messageDiv.innerHTML = `
                    <div class="inline-block px-3 py-2 rounded-2xl max-w-[85%] ${bubbleClass} text-sm" style="white-space: normal; word-break: break-word;">
                        ${escapeHtml(text)}
                    </div>
                `;
                messagesDiv.appendChild(messageDiv);
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            }

            function escapeHtml(str) {
                if (!str) return '';
                return str
                    .replace(/[&<>]/g, function (m) {
                        if (m === '&') return '&amp;';
                        if (m === '<') return '&lt;';
                        if (m === '>') return '&gt;';
                        return m;
                    })
                    .replace(/\n/g, '<br>'); // tambahkan ini agar enter terbaca
            }

            let isLoading = false;

            function showTyping() {
                const typingDiv = document.createElement('div');
                typingDiv.className = 'text-left';
                typingDiv.id = 'typing-indicator';
                typingDiv.innerHTML = '<span class="inline-block px-3 py-2 rounded-2xl bg-white border border-[#E2E8F0] text-[#64748B] text-sm">Mengetik...</span>';
                messagesDiv.appendChild(typingDiv);
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            }

            function hideTyping() {
                const typing = document.getElementById('typing-indicator');
                if (typing) typing.remove();
            }

            function parseJsonSafely(response) {
                const contentType = response.headers.get('content-type') || '';

                if (contentType.includes('application/json')) {
                    return response.json().catch(() => null);
                }

                return response.text().then((text) => {
                    if (!text) return null;

                    try {
                        return JSON.parse(text);
                    } catch (error) {
                        return null;
                    }
                });
            }

            async function sendMessage() {
                const message = input.value.trim();
                if (!message || isLoading) return;

                isLoading = true;
                addMessage('user', message);
                input.value = '';
                showTyping();

                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 60000);

                try {
                    const response = await fetch(chatUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ message: message }),
                        signal: controller.signal
                    });

                    const data = await parseJsonSafely(response);
                    hideTyping();

                    if (!response.ok) {
                        const statusMessages = {
                            404: 'Endpoint chat tidak ditemukan. Muat ulang halaman.',
                            419: 'Sesi halaman kedaluwarsa. Muat ulang halaman.',
                            500: 'Server sedang error. Silakan coba lagi.'
                        };

                        addMessage('assistant', data?.error || statusMessages[response.status] || 'Permintaan gagal. Silakan coba lagi.');
                        return;
                    }

                    if (!data || typeof data !== 'object' || typeof data.reply !== 'string' || data.reply.trim() === '') {
                        addMessage('assistant', 'Respons server tidak valid.');
                        return;
                    }

                    let replyText = data.reply;
                    if (data.source === 'offline') {
                        replyText = '⚡ ' + replyText;
                    }
                    addMessage('assistant', replyText);


                } catch (error) {
                    hideTyping();
                    const message = error.name === 'AbortError'
                        ? 'Permintaan terlalu lama. Silakan coba lagi.'
                        : 'Server tidak dapat dijangkau. Periksa koneksi Anda.';
                    addMessage('assistant', message);

                } finally {
                    clearTimeout(timeoutId);
                    isLoading = false;
                }
            }

            sendBtn.addEventListener('click', sendMessage);
            input.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') sendMessage();
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const profileTrigger = document.getElementById('profile-photo-trigger');
            const profileModal = document.getElementById('profile-photo-modal');
            const profileOverlay = document.getElementById('profile-photo-overlay');
            const profileClose = document.getElementById('profile-photo-close');
            const profileTabs = document.querySelectorAll('[data-profile-tab]');
            const profilePhotoPanel = document.getElementById('profile-photo-panel');
            const profileBioPanel = document.getElementById('profile-bio-panel');

            function openProfileModal() {
                if (!profileModal) return;
                profileModal.classList.remove('hidden');
            }

            function closeProfileModal() {
                if (!profileModal) return;
                profileModal.classList.add('hidden');
            }

            function switchProfileTab(tabName) {
                if (!profilePhotoPanel || !profileBioPanel) return;

                profileTabs.forEach((tab) => {
                    const isActive = tab.dataset.profileTab === tabName;
                    tab.classList.toggle('text-[#16A34A]', isActive);
                    tab.classList.toggle('text-[#64748B]', !isActive);
                    tab.classList.toggle('border-[color:var(--primary-color)]', isActive);
                    tab.classList.toggle('border-transparent', !isActive);
                    tab.classList.toggle('hover:text-[color:var(--primary-color)]', !isActive);
                });

                profilePhotoPanel.classList.toggle('hidden', tabName !== 'photo');
                profileBioPanel.classList.toggle('hidden', tabName !== 'bio');
            }

            if (profileTrigger) {
                profileTrigger.addEventListener('click', openProfileModal);
            }

            if (profileOverlay) {
                profileOverlay.addEventListener('click', closeProfileModal);
            }

            if (profileClose) {
                profileClose.addEventListener('click', closeProfileModal);
            }

            profileTabs.forEach((tab) => {
                tab.addEventListener('click', function () {
                    switchProfileTab(this.dataset.profileTab);
                });
            });
        });
    </script>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-[#E2E8F0] py-10 relative z-10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">

            <!-- Branding details -->
            <div class="text-center md:text-left space-y-1">
                <span class="text-sm font-bold tracking-wider uppercase text-[#0F172A]">Adrian Tikta Aditya</span>
                <span class="block text-xs text-[#64748B]">Progamming Software</span>
            </div>

            <!-- Copyright and licensing -->
            <div class="text-center text-xs text-[#64748B]">
                © 2026 Adrian Tikta Aditya. All Rights Reserved.
            </div>

            <!-- Social Media Icons (hover turns green and lifts) -->
            <div class="flex gap-4 items-center justify-center">
                <!-- LinkedIn -->
                <a href="https://linkedin.com/in/adriantikta" target="_blank" rel="noopener"
                    class="w-9 h-9 rounded-full border border-[#E2E8F0] flex items-center justify-center text-[#64748B] hover:text-[color:var(--primary-color)] hover:border-[color:var(--primary-color)]/30 transition-all hover:-translate-y-0.5 shadow-xs"
                    aria-label="LinkedIn">
                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.779-1.75-1.75s.784-1.75 1.75-1.75 1.75.779 1.75 1.75-.784 1.75-1.75 1.75zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                    </svg>
                </a>
                <!-- GitHub -->
                <a href="https://github.com/ZeroXs09" target="_blank" rel="noopener"
                    class="w-9 h-9 rounded-full border border-[#E2E8F0] flex items-center justify-center text-[#64748B] hover:text-[color:var(--primary-color)] hover:border-[color:var(--primary-color)]/30 transition-all hover:-translate-y-0.5 shadow-xs"
                    aria-label="GitHub">
                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12" />
                    </svg>
                </a>
                <!-- Instagram -->
                <a href="https://instagram.com/adriantikta" target="_blank" rel="noopener"
                    class="w-9 h-9 rounded-full border border-[#E2E8F0] flex items-center justify-center text-[#64748B] hover:text-[color:var(--primary-color)] hover:border-[color:var(--primary-color)]/30 transition-all hover:-translate-y-0.5 shadow-xs"
                    aria-label="Instagram">
                    <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                    </svg>
                </a>
            </div>
        </div>
    </footer>

@endsection