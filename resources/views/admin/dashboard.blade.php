@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] py-8 px-4">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[#0F172A]">Admin Dashboard</h1>
                <p class="text-sm text-[#64748B]">Welcome back, {{ Auth::user()->name }}</p>
            </div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#64748B] hover:text-[#22C55E] bg-white px-4 py-2 rounded-full border border-[#E2E8F0] shadow-sm transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Back to Portfolio
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
            <div class="bg-white border border-[#E2E8F0] rounded-3xl p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#22C55E]/10 flex items-center justify-center text-[#22C55E]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-[#64748B] font-medium">Total Users</p>
                        <p class="text-2xl font-bold text-[#0F172A]">{{ $totalUsers }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-3xl p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-[#64748B] font-medium">Total Messages</p>
                        <p class="text-2xl font-bold text-[#0F172A]">{{ $totalMessages }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-3xl p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-[#64748B] font-medium">Unread Messages</p>
                        <p class="text-2xl font-bold text-[#0F172A]">{{ $unreadMessages }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Management Modules -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Manage Projects Card -->
            <div class="bg-white border border-[#E2E8F0] rounded-3xl p-6 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-[#22C55E]/10 flex items-center justify-center text-[#22C55E]">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.25 9.75L16.5 12l-2.25 2.25m-4.5 0L7.5 12l2.25-2.25M6 20.25h12A2.25 2.25 0 0020.25 18V6A2.25 2.25 0 0018 3.75H6A2.25 2.25 0 003.75 6v12A2.25 2.25 0 006 20.25Z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-[#0F172A] mb-1">Manage Projects</h3>
                        <p class="text-sm text-[#64748B] mb-4">Create, update, and remove portfolio projects instantly. Changes will immediately update chatbot contexts.</p>
                        <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#22C55E] hover:text-[#16A34A] transition-colors">
                            Open Management
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Manage Education Card -->
            <div class="bg-white border border-[#E2E8F0] rounded-3xl p-6 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-500">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.62 48.62 0 0112 20.9c4.956 0 9.31-1.766 12.74-4.663-.046-2.148-.21-4.269-.49-6.347m-17.99 0L12 3.013l7.99 4.318m-15.98 0a48.536 48.536 0 00-.68 2.817m15.98-2.817c.022.312.045.624.067.935m-2.2 3.078c0 1.414-1.032 2.56-2.3 2.56s-2.3-1.146-2.3-2.56" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-[#0F172A] mb-1">Manage Education</h3>
                        <p class="text-sm text-[#64748B] mb-4">Edit academic history, courses, and qualifications. Timeline and chatbot resources sync dynamically.</p>
                        <a href="{{ route('admin.education.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-indigo-500 hover:text-indigo-600 transition-colors">
                            Open Management
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="bg-white border border-[#E2E8F0] rounded-3xl shadow-sm overflow-hidden">
            <div class="p-6 border-b border-[#E2E8F0]">
                <h2 class="text-lg font-bold text-[#0F172A]">Recent Messages</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#F8FAFC]">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Message</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse ($recentMessages as $message)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-[#0F172A]">{{ $message->name }}</td>
                                <td class="px-6 py-4 text-sm text-[#64748B]">{{ $message->email }}</td>
                                <td class="px-6 py-4 text-sm text-[#64748B] max-w-xs truncate">{{ $message->message }}</td>
                                <td class="px-6 py-4 text-sm text-[#64748B]">{{ $message->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-sm text-[#64748B]">No messages yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.messages') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#22C55E] hover:text-[#16A34A]">
                    View All Messages
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>

    </div>
</div>
@endsection
