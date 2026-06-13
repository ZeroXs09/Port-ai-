@extends('layouts.app')

@section('title', 'Edit Project | Admin')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] py-12 px-4 sm:px-6 lg:px-8 pt-24">
    <div class="max-w-2xl mx-auto">
        
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-[#0F172A] tracking-tight">Edit Project</h1>
                <p class="text-sm text-[#64748B] mt-1">Modify details for "{{ $project->name }}".</p>
            </div>
            <a href="{{ route('admin.projects.index') }}" class="group inline-flex items-center gap-2 bg-white text-[#0F172A] border border-[#E2E8F0] font-semibold text-xs uppercase tracking-wider px-5 py-3 rounded-full shadow-xs hover:border-[color:var(--primary-color)]/40 hover:text-[color:var(--primary-color)] transition-all duration-300">
                Cancel
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 md:p-8 shadow-sm">
            <form action="{{ route('admin.projects.update', $project) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2 ml-1">
                        Project Name <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}" placeholder="e.g. Shooting Range Game" class="w-full px-4 py-3 rounded-xl border @error('name') border-rose-500 @else border-[#E2E8F0] @enderror text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10" required>
                    @error('name')
                        <span class="text-xs text-rose-500 mt-1 block ml-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="category" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2 ml-1">
                            Category <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="category" id="category" value="{{ old('category', $project->category) }}" placeholder="e.g. GAME ENGINE" class="w-full px-4 py-3 rounded-xl border @error('category') border-rose-500 @else border-[#E2E8F0] @enderror text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10" required>
                        @error('category')
                            <span class="text-xs text-rose-500 mt-1 block ml-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="year" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2 ml-1">
                            Year <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="year" id="year" value="{{ old('year', $project->year) }}" placeholder="e.g. 2025" class="w-full px-4 py-3 rounded-xl border @error('year') border-rose-500 @else border-[#E2E8F0] @enderror text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10" required>
                        @error('year')
                            <span class="text-xs text-rose-500 mt-1 block ml-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="tech_stack" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2 ml-1">
                        Tech Stack <span class="text-slate-400 font-normal">(Comma separated)</span>
                    </label>
                    <input type="text" name="tech_stack" id="tech_stack" value="{{ old('tech_stack', $project->tech_stack) }}" placeholder="e.g. Laravel, Tailwind CSS, Alpine.js" class="w-full px-4 py-3 rounded-xl border @error('tech_stack') border-rose-500 @else border-[#E2E8F0] @enderror text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10">
                    @error('tech_stack')
                        <span class="text-xs text-rose-500 mt-1 block ml-1">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2 ml-1">
                        Description <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="description" id="description" rows="6" placeholder="Describe the project objective, features, and achievements..." class="w-full px-4 py-3 rounded-xl border @error('description') border-rose-500 @else border-[#E2E8F0] @enderror text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10 resize-none" required>{{ old('description', $project->description) }}</textarea>
                    @error('description')
                        <span class="text-xs text-rose-500 mt-1 block ml-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-[#E2E8F0]">
                    <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center bg-white text-[#0F172A] border border-[#E2E8F0] font-semibold text-xs uppercase tracking-wider px-6 py-3.5 rounded-full shadow-xs hover:bg-slate-50 transition-all duration-300">
                        Cancel
                    </a>
                    <button type="submit" class="inline-flex items-center bg-gradient-to-r from-[color:var(--primary-color)] to-[#16A34A] text-white font-semibold text-xs uppercase tracking-wider px-6 py-3.5 rounded-full shadow-lg shadow-[color:var(--primary-color)]/15 hover:shadow-xl hover:shadow-[color:var(--primary-color)]/25 transition-all duration-300 hover:scale-[1.02]">
                        Update Project
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
