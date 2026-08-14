<x-layout>
    <x-slot:title>Manage Borrowings - Librarian Panel</x-slot:title>

    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 font-heading">Borrowing Requests & Returns</h1>
                <p class="text-slate-500 text-sm mt-0.5">Approve student loan requests, record returned books, and check fine payments</p>
            </div>
        </div>
    </x-slot:header>

    <!-- Filters & Search -->
    <div class="mb-6 bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <form method="GET" action="{{ route('borrowings.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Search Student / Book</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Student name, ID, or book title..."
                    class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
            </div>

            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Filter Status</label>
                <select name="status" class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending Approval</option>
                    <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Active Approved Loans</option>
                    <option value="returned" {{ $status === 'returned' ? 'selected' : '' }}>Returned Books</option>
                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected Requests</option>
                </select>
            </div>

            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-grow py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    Apply Filter
                </button>
                @if($search || $status)
                    <a href="{{ route('borrowings.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg border border-slate-300 transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Borrowing Records Table -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4">Borrower (Student)</th>
                        <th class="p-4">Book Title</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Dates (Borrowed / Due)</th>
                        <th class="p-4">Fine Amount</th>
                        <th class="p-4 text-right">Librarian Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($borrowings as $b)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-4">
                                <div class="font-bold text-slate-900">{{ $b->user->name }}</div>
                                <div class="text-xs text-blue-600 font-semibold">ID: {{ $b->user->student_id ?? 'N/A' }}</div>
                                <div class="text-[11px] text-slate-500">{{ $b->user->email }}</div>
                            </td>
                            <td class="p-4">
                                <div class="font-semibold text-slate-800 line-clamp-1 max-w-xs">{{ $b->book->title }}</div>
                                <div class="text-xs text-slate-500">By {{ $b->book->author }}</div>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider
                                    @if($b->status === 'pending') bg-amber-100 text-amber-800 border border-amber-200
                                    @elseif($b->status === 'approved') bg-blue-100 text-blue-800 border border-blue-200
                                    @elseif($b->status === 'returned') bg-emerald-100 text-emerald-800 border border-emerald-200
                                    @else bg-red-100 text-red-800 border border-red-200 @endif">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="p-4 text-xs text-slate-600">
                                @if($b->borrowed_at)
                                    <div>Borrowed: {{ $b->borrowed_at->format('M d, Y') }}</div>
                                    <div>Due: <span class="{{ $b->due_at && $b->due_at->isPast() && $b->status === 'approved' ? 'text-red-600 font-bold' : '' }}">{{ $b->due_at ? $b->due_at->format('M d, Y') : '-' }}</span></div>
                                    @if($b->returned_at)
                                        <div class="text-emerald-700 font-medium">Returned: {{ $b->returned_at->format('M d, Y') }}</div>
                                    @endif
                                @else
                                    <span class="text-slate-400">Requested: {{ $b->created_at->format('M d, Y') }}</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($b->fine_amount > 0)
                                    <div class="font-bold text-red-600">${{ number_format($b->fine_amount, 2) }}</div>
                                    <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded {{ $b->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $b->payment_status }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">$0.00</span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-2">
                                @if($b->status === 'pending')
                                    <form method="POST" action="{{ route('borrowings.approve', $b->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('borrowings.reject', $b->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Reject</button>
                                    </form>
                                @elseif($b->status === 'approved')
                                    <form method="POST" action="{{ route('borrowings.return', $b->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Mark Returned</button>
                                    </form>
                                @else
                                    <a href="{{ route('receipts.show', $b->id) }}" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg border border-slate-300 transition">
                                        Receipt
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-slate-500">No borrowing records match your criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($borrowings->hasPages())
            <div class="p-4 bg-white border-t border-slate-200">
                {{ $borrowings->links() }}
            </div>
        @endif
    </div>
</x-layout>
