<x-layout>
    <x-slot:title>My Borrowing History - Student Portal</x-slot:title>

    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 font-heading">My Borrowed Books History</h1>
                <p class="text-slate-500 text-sm mt-0.5">Track your borrowing requests, pay borrowing fees via PayWay, and print receipts</p>
            </div>
            <a href="{{ route('books.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                + Borrow Another Book
            </a>
        </div>
    </x-slot:header>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4">Book Details</th>
                        <th class="p-4">Approval Status</th>
                        <th class="p-4">Borrow / Due Date</th>
                        <th class="p-4">Borrowing Fee / Fine</th>
                        <th class="p-4 text-right">Actions / PayWay</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($borrowings as $b)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-4 flex items-center space-x-3">
                                <img src="{{ $b->book->cover_url }}" alt="{{ $b->book->title }}" class="w-12 h-16 object-cover rounded border border-slate-200 shadow-sm">
                                <div>
                                    <a href="{{ route('books.show', $b->book->id) }}" class="font-bold text-slate-900 hover:text-blue-600 transition line-clamp-1 max-w-xs font-heading">{{ $b->book->title }}</a>
                                    <div class="text-xs text-slate-500">Author: {{ $b->book->author }}</div>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider
                                    @if($b->status === 'pending') bg-amber-100 text-amber-800 border border-amber-200
                                    @elseif($b->status === 'approved') bg-blue-100 text-blue-800 border border-blue-200
                                    @elseif($b->status === 'returned') bg-emerald-100 text-emerald-800 border border-emerald-200
                                    @else bg-red-100 text-red-800 border border-red-200 @endif">
                                    {{ $b->status === 'approved' && $b->payment_status === 'unpaid' ? 'Approved (Pay Required)' : $b->status }}
                                </span>
                            </td>
                            <td class="p-4 text-xs text-slate-600">
                                @if($b->borrowed_at)
                                    <div>Borrowed: {{ $b->borrowed_at->format('M d, Y') }}</div>
                                    <div>Due: <span class="{{ $b->due_at && $b->due_at->isPast() && $b->status === 'approved' ? 'text-red-600 font-bold' : '' }}">{{ $b->due_at ? $b->due_at->format('M d, Y') : '-' }}</span></div>
                                @else
                                    <span class="text-slate-400">Awaiting Librarian Approval</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($b->fine_amount > 0)
                                    <div class="font-bold text-slate-900">${{ number_format($b->fine_amount, 2) }}</div>
                                    <span class="text-[10px] font-semibold uppercase px-2 py-0.5 rounded {{ $b->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $b->payment_status === 'unpaid' ? 'Unpaid Fee' : 'Paid' }}
                                    </span>
                                @else
                                    <span class="text-xs text-slate-400">$0.00</span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-2">
                                @if($b->fine_amount > 0 && $b->payment_status === 'unpaid')
                                    <a href="{{ route('payway.checkout', $b->id) }}" class="px-3.5 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition inline-flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        Pay Fee (${{ number_format($b->fine_amount, 2) }})
                                    </a>
                                @else
                                    <a href="{{ route('receipts.show', $b->id) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg border border-slate-300 transition">
                                        View Receipt
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-500">You haven't requested any books yet.</td>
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
