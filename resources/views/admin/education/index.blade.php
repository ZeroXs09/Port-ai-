@extends('layouts.app')

@section('title', 'Manage Education | Admin')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] py-12 px-4 sm:px-6 lg:px-8 pt-24">
    <div class="max-w-7xl mx-auto">
        
        <!-- Flash Messages -->
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center justify-between shadow-sm animate-fadeIn">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        <!-- Header Card -->
        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 md:p-8 shadow-sm mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h1 class="text-3xl font-extrabold text-[#0F172A] tracking-tight">Manage Education</h1>
                    <p class="text-sm text-[#64748B] mt-1">Add, update, or remove educational timeline landmarks displayed on your creative workspace.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="group inline-flex items-center gap-2 bg-white text-[#0F172A] border border-[#E2E8F0] font-semibold text-xs uppercase tracking-wider px-5 py-3 rounded-full shadow-xs hover:border-[color:var(--primary-color)]/40 hover:text-[color:var(--primary-color)] transition-all duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 text-[#64748B] group-hover:text-[color:var(--primary-color)] transition-colors">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                        </svg>
                        Back to Dashboard
                    </a>
                    <a href="{{ route('admin.education.create') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-[color:var(--primary-color)] to-[#16A34A] text-white font-semibold text-xs uppercase tracking-wider px-5 py-3 rounded-full shadow-md shadow-[color:var(--primary-color)]/15 hover:shadow-lg hover:shadow-[color:var(--primary-color)]/25 transition-all duration-300 hover:scale-[1.02]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Add Education
                    </a>
                </div>
            </div>
            
            <hr class="my-6 border-[#E2E8F0]">

            <!-- Filter Controls -->
            <form action="{{ route('admin.education.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                <div class="sm:col-span-3">
                    <label for="search" class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2 ml-1">Search Title</label>
                    <input type="text" name="search" id="search" value="{{ $search }}" placeholder="Search academic titles..." class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] text-sm text-[#0F172A] bg-white placeholder-[#64748B]/45 transition-all focus:outline-none focus:border-[color:var(--primary-color)] focus:ring-2 focus:ring-[color:var(--primary-color)]/10">
                </div>
                
                <div class="flex gap-2 col-span-1">
                    <button type="submit" class="flex-1 bg-slate-900 text-white font-semibold text-xs uppercase tracking-wider py-3 px-4 rounded-xl hover:bg-slate-800 transition-colors shadow-xs">
                        Search
                    </button>
                    @if($search)
                        <a href="{{ route('admin.education.index') }}" class="bg-slate-100 hover:bg-slate-200 text-[#0F172A] font-semibold text-xs uppercase tracking-wider py-3 px-4 rounded-xl transition-colors flex items-center justify-center border border-[#E2E8F0]">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white border border-[#E2E8F0] rounded-2xl shadow-sm overflow-hidden mb-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#F8FAFC] border-b border-[#E2E8F0]">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-[#64748B] uppercase tracking-wider">Title</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#64748B] uppercase tracking-wider">Year</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#64748B] uppercase tracking-wider">Description</th>
                            <th class="px-6 py-4 text-xs font-bold text-[#64748B] uppercase tracking-wider text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse($education as $edu)
                            <tr class="hover:bg-slate-50 transition-colors duration-250">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-[#0F172A] text-sm">{{ $edu->title }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-[#0F172A] font-medium">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-800 border border-indigo-100 font-mono">
                                        {{ $edu->year }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-[#64748B] max-w-md truncate">
                                    {{ $edu->description }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium">
                                    <div class="flex justify-end items-center gap-3">
                                        <a href="{{ route('admin.education.edit', $edu) }}" class="text-xs font-bold text-indigo-500 hover:text-indigo-700 transition-colors">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.education.destroy', $edu) }}" method="POST" onsubmit="return confirm('Delete this education?')" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-rose-500 hover:text-rose-700 transition-colors">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-sm text-[#64748B]">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 text-slate-300">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.62 48.62 0 0112 20.9c4.956 0 9.31-1.766 12.74-4.663-.046-2.148-.21-4.269-.49-6.347m-17.99 0L12 3.013l7.99 4.318m-15.98 0a48.536 48.536 0 00-.68 2.817m15.98-2.817c.022.312.045.624.067.935m-2.2 3.078c0 1.414-1.032 2.56-2.3 2.56s-2.3-1.146-2.3-2.56" />
                                        </svg>
                                        <span>No education records found matching the search criteria.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($education->hasPages())
                <div class="px-6 py-4 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                    {{ $education->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
