@extends('layouts.app')

@section('title', 'Profile | Adrian Tikta Aditya')

@section('content')
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-12 relative">

        <!-- Back button -->
        <div class="absolute top-6 left-6 z-20">
            <a href="{{ route('home') }}"
                class="group inline-flex items-center gap-2 text-xs font-semibold text-[#64748B] hover:text-[#22C55E] bg-white px-4 py-2 rounded-full border border-[#E2E8F0] shadow-sm transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                    stroke="currentColor"
                    class="w-4 h-4 text-[#64748B] group-hover:text-[#22C55E] transform group-hover:-translate-x-0.5 transition-all">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Back to Portfolio</span>
            </a>
        </div>

        <div class="w-full max-w-md bg-white border border-[#E2E8F0] rounded-3xl p-8 md:p-10 shadow-xl shadow-[#0F172A]/5">

            <!-- Header -->
            <div class="text-center mb-8">
                <div
                    class="w-12 h-12 rounded-2xl bg-[#22C55E]/10 border border-[#22C55E]/20 flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-6 h-6 text-[#22C55E]">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-[#0F172A] tracking-tight">My Profile</h1>
                <p class="text-[#64748B] text-xs mt-1.5">Update your personal information</p>
            </div>

            <!-- Alert messages -->
            @if (session('success'))
                <div
                    class="mb-6 bg-[#22C55E]/10 border border-[#22C55E]/25 text-[#16A34A] text-xs font-medium px-4 py-3 rounded-2xl flex items-center gap-2.5 animate-fadeIn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor" class="w-4 h-4 flex-shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div
                    class="mb-6 bg-rose-50 border border-rose-100 text-rose-600 text-xs font-medium px-4 py-3 rounded-2xl flex items-center gap-2.5 animate-fadeIn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor" class="w-4 h-4 flex-shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <!-- Name Input -->
                <div>
                    <label for="name" class="block text-xs font-semibold text-[#0F172A] mb-1.5 ml-1">Full Name</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#64748B]">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </span>
                        <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}"
                            placeholder="John Doe"
                            class="w-full pl-11 pr-4 py-3 rounded-2xl border border-[#E2E8F0] text-sm text-[#0F172A] bg-white placeholder-[#64748B]/50 transition-all duration-300 focus:outline-none focus:border-[#22C55E] focus:ring-2 focus:ring-[#22C55E]/10">
                    </div>
                    @error('name')
                        <p class="text-[11px] text-rose-500 mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-[#0F172A] mb-1.5 ml-1">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#64748B]">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25H4.5A2.25 2.25 0 012.25 17.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5H4.5a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                        </span>
                        <input type="email" name="email" id="email" required value="{{ old('email', $user->email) }}"
                            placeholder="john@company.com"
                            class="w-full pl-11 pr-4 py-3 rounded-2xl border border-[#E2E8F0] text-sm text-[#0F172A] bg-white placeholder-[#64748B]/50 transition-all duration-300 focus:outline-none focus:border-[#22C55E] focus:ring-2 focus:ring-[#22C55E]/10">
                    </div>
                    @error('email')
                        <p class="text-[11px] text-rose-500 mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Input (optional) -->
                <div>
                    <div class="flex justify-between items-center mb-1.5 ml-1">
                        <label for="password" class="text-xs font-semibold text-[#0F172A]">New Password</label>
                        <span class="text-[11px] text-[#64748B]">Leave blank to keep current</span>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#64748B]">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                        </span>
                        <input type="password" name="password" id="password" placeholder="••••••••"
                            class="w-full pl-11 pr-4 py-3 rounded-2xl border border-[#E2E8F0] text-sm text-[#0F172A] bg-white placeholder-[#64748B]/50 transition-all duration-300 focus:outline-none focus:border-[#22C55E] focus:ring-2 focus:ring-[#22C55E]/10">
                    </div>
                    @error('password')
                        <p class="text-[11px] text-rose-500 mt-1 ml-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="group relative w-full flex items-center justify-center gap-2 bg-gradient-to-r from-[#22C55E] to-[#16A34A] text-white font-semibold text-sm py-3 px-6 rounded-2xl shadow-lg shadow-[#22C55E]/15 hover:shadow-xl hover:shadow-[#22C55E]/25 transition-all duration-300 overflow-hidden hover:scale-[1.02] active:scale-95 cursor-pointer">
                    <span>Update Profile</span>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                        stroke="currentColor"
                        class="w-4 h-4 transform group-hover:translate-x-0.5 transition-transform duration-300">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
@endsection