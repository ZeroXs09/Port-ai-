@extends('layouts.app')

@section('title', 'Website Settings | Admin')

@section('content')
    <div class="min-h-screen bg-[#F8FAFC] px-6 py-10 relative z-10">
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-[#0F172A]">Website Settings</h1>
                    <p class="text-sm text-[#64748B] mt-1">Manage public portfolio content, branding, and primary theme color.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#64748B] hover:text-[#22C55E] bg-white px-4 py-2 rounded-full border border-[#E2E8F0] shadow-sm transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Back to Dashboard
                </a>
            </div>

            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-[#22C55E]/20 bg-[#22C55E]/10 px-5 py-4 text-sm font-semibold text-[#16A34A]">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="bg-white border border-[#E2E8F0] rounded-3xl shadow-sm p-6">
                    <h2 class="text-base font-bold text-[#0F172A] mb-5">General</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="website_name" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Website Name</label>
                            <input
                                type="text"
                                id="website_name"
                                name="website_name"
                                value="{{ old('website_name', setting('website_name', 'Adrian Tikta Aditya')) }}"
                                class="w-full rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] px-4 py-3 text-sm text-[#0F172A] outline-none focus:border-[#22C55E] focus:ring-4 focus:ring-[#22C55E]/10"
                                required>
                            @error('website_name')
                                <p class="mt-2 text-xs font-semibold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="primary_color" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Primary Color</label>
                            <div class="flex items-center gap-3">
                                <input
                                    type="color"
                                    id="primary_color"
                                    name="primary_color"
                                    value="{{ old('primary_color', setting('primary_color', '#22C55E')) }}"
                                    class="h-12 w-14 rounded-2xl border border-[#E2E8F0] bg-white p-1">
                                <input
                                    type="text"
                                    name="primary_color_text"
                                    value="{{ old('primary_color', setting('primary_color', '#22C55E')) }}"
                                    class="w-full rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] px-4 py-3 text-sm text-[#0F172A] outline-none focus:border-[#22C55E] focus:ring-4 focus:ring-[#22C55E]/10"
                                    readonly>
                            </div>
                            @error('primary_color')
                                <p class="mt-2 text-xs font-semibold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="website_description" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Website Description</label>
                            <textarea
                                id="website_description"
                                name="website_description"
                                rows="4"
                                class="w-full rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] px-4 py-3 text-sm text-[#0F172A] outline-none focus:border-[#22C55E] focus:ring-4 focus:ring-[#22C55E]/10 resize-none"
                                required>{{ old('website_description', setting('website_description', 'Student Developer portfolio showcasing projects, skills, and experience.')) }}</textarea>
                            @error('website_description')
                                <p class="mt-2 text-xs font-semibold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-[#E2E8F0] rounded-3xl shadow-sm p-6">
                    <h2 class="text-base font-bold text-[#0F172A] mb-5">Branding Assets</h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-3">Logo</label>
                            <div class="mb-3 flex h-20 items-center justify-center rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                                @if(setting('logo_path') && file_exists(public_path(setting('logo_path'))))
                                    <img src="{{ asset(setting('logo_path')) }}" alt="Current Logo" class="h-12 w-auto object-contain">
                                @else
                                    <span class="text-xs text-[#64748B]">No logo uploaded</span>
                                @endif
                            </div>
                            <input
                                type="file"
                                name="logo"
                                accept="image/jpeg,image/png,image/svg+xml,image/webp"
                                class="w-full text-xs text-[#64748B] file:mr-3 file:rounded-full file:border-0 file:bg-[#22C55E]/10 file:px-3 file:py-2 file:text-xs file:font-bold file:text-[#16A34A]">
                            @error('logo')
                                <p class="mt-2 text-xs font-semibold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-3">Favicon</label>
                            <div class="mb-3 flex h-20 items-center justify-center rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                                @if(setting('favicon_path') && file_exists(public_path(setting('favicon_path'))))
                                    <img src="{{ asset(setting('favicon_path')) }}" alt="Current Favicon" class="h-10 w-10 object-contain">
                                @else
                                    <span class="text-xs text-[#64748B]">No favicon uploaded</span>
                                @endif
                            </div>
                            <input
                                type="file"
                                name="favicon"
                                accept="image/x-icon,image/png"
                                class="w-full text-xs text-[#64748B] file:mr-3 file:rounded-full file:border-0 file:bg-[#22C55E]/10 file:px-3 file:py-2 file:text-xs file:font-bold file:text-[#16A34A]">
                            @error('favicon')
                                <p class="mt-2 text-xs font-semibold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-3">Profile Photo</label>
                            <div class="mb-3 flex h-20 items-center justify-center rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                                @if(setting('profile_photo_path') && file_exists(public_path(setting('profile_photo_path'))))
                                    <img src="{{ asset(setting('profile_photo_path')) }}" alt="Current Profile Photo" class="h-16 w-16 rounded-full object-cover">
                                @else
                                    <span class="text-xs text-[#64748B]">No profile photo uploaded</span>
                                @endif
                            </div>
                            <input
                                type="file"
                                name="profile_photo"
                                accept="image/jpeg,image/png,image/webp"
                                class="w-full text-xs text-[#64748B] file:mr-3 file:rounded-full file:border-0 file:bg-[#22C55E]/10 file:px-3 file:py-2 file:text-xs file:font-bold file:text-[#16A34A]">
                            @error('profile_photo')
                                <p class="mt-2 text-xs font-semibold text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-[#E2E8F0] rounded-3xl shadow-sm p-6">
                    <h2 class="text-base font-bold text-[#0F172A] mb-5">Profile Summary</h2>

                    <div>
                        <label for="short_bio" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Short Bio</label>
                        <textarea
                            id="short_bio"
                            name="short_bio"
                            rows="4"
                            class="w-full rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] px-4 py-3 text-sm text-[#0F172A] outline-none focus:border-[#22C55E] focus:ring-4 focus:ring-[#22C55E]/10 resize-none"
                            required>{{ old('short_bio', setting('short_bio', 'Student Developer passionate about coding, web development, and building modern digital experiences.')) }}</textarea>
                        @error('short_bio')
                            <p class="mt-2 text-xs font-semibold text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-full bg-[#22C55E] px-6 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-[#22C55E]/15 transition-all hover:scale-[1.02] active:scale-95">
                        Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const colorInput = document.getElementById('primary_color');
            const colorText = document.querySelector('input[name="primary_color_text"]');

            if (colorInput && colorText) {
                colorInput.addEventListener('input', function() {
                    colorText.value = this.value;
                });
            }
        });
    </script>
@endsection
