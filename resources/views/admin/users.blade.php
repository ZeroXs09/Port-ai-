@extends('layouts.admin')

@section('title', 'Manage Users | Admin')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] py-8 px-4">
    <div class="max-w-7xl mx-auto">
        
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#64748B] hover:text-[#22C55E] mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Back to Dashboard
                </a>
                <h1 class="text-2xl font-bold text-[#0F172A]">Manage Users</h1>
                <p class="text-sm text-[#64748B]">View and manage registered users</p>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 bg-[#22C55E]/10 border border-[#22C55E]/25 text-[#16A34A] text-xs font-medium px-4 py-3 rounded-2xl flex items-center gap-2.5 animate-fadeIn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 flex-shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 bg-rose-50 border border-rose-100 text-rose-600 text-xs font-medium px-4 py-3 rounded-2xl flex items-center gap-2.5 animate-fadeIn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 flex-shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Users Table -->
        <div class="bg-white border border-[#E2E8F0] rounded-3xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#F8FAFC]">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Joined</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-[#64748B] uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse ($users as $user)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-[#22C55E] text-white text-xs font-bold flex items-center justify-center">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <span class="text-sm font-medium text-[#0F172A]">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-[#64748B]">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full
                                        {{ $user->role === 'admin' ? 'bg-[#22C55E]/10 text-[#16A34A]' : 'bg-slate-100 text-[#64748B]' }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-[#64748B]">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4 text-right">
                                    @if ($user->id !== Auth::id())
                                        <form action="{{ route('admin.users.delete', $user) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-semibold text-rose-500 hover:text-rose-600 transition-colors">
                                                Delete
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-[#64748B]">Current</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-sm text-[#64748B]">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div class="p-4 border-t border-[#E2E8F0]">
                    {{ $users->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
