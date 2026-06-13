@extends('layouts.admin')

@section('title', 'Messages | Admin')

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
                <h1 class="text-2xl font-bold text-[#0F172A]">Contact Messages</h1>
                <p class="text-sm text-[#64748B]">View and manage contact form submissions</p>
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

        <!-- Messages Table -->
        <div class="bg-white border border-[#E2E8F0] rounded-3xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-[#F8FAFC]">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Message</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-[#64748B] uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-right text-xs font-bold text-[#64748B] uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse ($messages as $message)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 text-sm font-medium text-[#0F172A]">{{ $message->name }}</td>
                                <td class="px-6 py-4 text-sm text-[#64748B]">{{ $message->email }}</td>
                                <td class="px-6 py-4 text-sm text-[#64748B] max-w-md">
                                    <div class="line-clamp-2">{{ $message->message }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full
                                        {{ $message->is_read ? 'bg-slate-100 text-[#64748B]' : 'bg-[#22C55E]/10 text-[#16A34A]' }}">
                                        {{ $message->is_read ? 'Read' : 'Unread' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-[#64748B]">{{ $message->created_at->format('M d, Y H:i') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.messages.delete', $message) }}" method="POST" class="inline" onsubmit="return confirm('Delete this message?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-rose-500 hover:text-rose-600 transition-colors">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-sm text-[#64748B]">No messages found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($messages->hasPages())
                <div class="p-4 border-t border-[#E2E8F0]">
                    {{ $messages->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
