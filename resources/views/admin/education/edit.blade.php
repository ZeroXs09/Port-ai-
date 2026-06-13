@extends('layouts.app')

@section('title', 'Edit Education | Admin')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] py-12 px-4 sm:px-6 lg:px-8 pt-24">
    <div class="max-w-2xl mx-auto">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-[#0F172A] tracking-tight">Edit Education</h1>
                <p class="text-sm text-[#64748B] mt-1">Modify details for educational milestone "{{ $education->title }}".</p>
            </div>
            <a href="{{ route('admin.education.index') }}" class="group inline-flex items-center gap-2 bg-white text-[#0F172A] border border-[#E2E8F0] font-semibold text-xs uppercase tracking-wider px-5 py-3 rounded-full shadow-xs hover:border-[color:var(--primary-color)]/40 hover:text-[color:var(--primary-color)] transition-all duration-300">
                Cancel
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 md:p-8 shadow-sm">
            <form action="{{ route('admin.education.update', $education) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2 ml-1">
                        Title / Institution <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $education->title) }}" placeholder="e.g. SMK Student - Rekayasa Perangkat Lunak" class="w-full px-4 py-3 rounded-xl border @error('title') border-rose-500 @else border-[#E2E8F0] @enderror text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10" required>
                    @error('title')
                        <span class="text-xs text-rose-500 mt-1 block ml-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="year" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2 ml-1">
                        Year Range <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="year" id="year" value="{{ old('year', $education->year) }}" placeholder="e.g. 2025 - CURRENT or 2023" class="w-full px-4 py-3 rounded-xl border @error('year') border-rose-500 @else border-[#E2E8F0] @enderror text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10" required>
                    @error('year')
                        <span class="text-xs text-rose-500 mt-1 block ml-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2 ml-1">
                        Description <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="description" id="description" rows="6" placeholder="Describe the courses studied, skills acquired, or details of this milestone..." class="w-full px-4 py-3 rounded-xl border @error('description') border-rose-500 @else border-[#E2E8F0] @enderror text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10 resize-none" required>{{ old('description', $education->description) }}</textarea>
                    @error('description')
                        <span class="text-xs text-rose-500 mt-1 block ml-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-[#E2E8F0]">
                    <a href="{{ route('admin.education.index') }}" class="inline-flex items-center bg-white text-[#0F172A] border border-[#E2E8F0] font-semibold text-xs uppercase tracking-wider px-6 py-3.5 rounded-full shadow-xs hover:bg-slate-50 transition-all duration-300">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center bg-gradient-to-r from-[color:var(--primary-color)] to-[#16A34A] text-white font-semibold text-xs uppercase tracking-wider px-6 py-3.5 rounded-full shadow-lg shadow-[color:var(--primary-color)]/15 hover:shadow-xl hover:shadow-[color:var(--primary-color)]/25 transition-all duration-300 hover:scale-[1.02]">
                        Update Education
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
