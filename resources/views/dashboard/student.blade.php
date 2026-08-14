<x-layout>
    <x-slot:title>Student Portal - Library System</x-slot:title>

    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 font-heading">Welcome, {{ $user->name }}</h1>
                <p class="text-slate-500 text-sm mt-0.5">Student ID: <span class="text-blue-600 font-semibold">{{ $user->student_id ?? 'N/A' }}</span> | Computer Science Department</p>
            </div>
            <a href="{{ route('books.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Explore Library Catalog
            </a>
        </div>
    </x-slot:header>

    <!-- Student Quick Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <!-- Active Loans -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Active Book Loans</div>
                    <div class="text-3xl font-bold text-slate-900 font-heading mt-1">{{ $myActiveBorrowings->count() }}</div>
                    <div class="text-xs text-slate-500 mt-1">Pending or Approved Loans</div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
            </div>
        </div>

        <!-- Unpaid Fees & Fines -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Unpaid Fees & Fines</div>
                    <div class="text-3xl font-bold font-heading mt-1 {{ $myUnpaidFines > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                        ${{ number_format($myUnpaidFines, 2) }}
                    </div>
                    <div class="text-xs text-slate-500 mt-1">
                        @if($myUnpaidFines > 0)
                            <span class="text-red-600 font-semibold">Payable via PayWay</span>
                        @else
                            <span class="text-emerald-600 font-semibold">All Payments Clear</span>
                        @endif
                    </div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-red-50 border border-red-100 flex items-center justify-center text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Total History -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Books Borrowed</div>
                    <div class="text-3xl font-bold text-slate-900 font-heading mt-1">{{ $myTotalBorrowingsCount }}</div>
                    <div class="text-xs text-slate-500 mt-1">Lifetime Borrow History</div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-cyan-50 border border-cyan-100 flex items-center justify-center text-cyan-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
        </div>

    </div>

    <!-- Active Borrowed Books Grid -->
    <div class="mb-10">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-slate-900 font-heading">My Current Borrowings</h2>
            <a href="{{ route('borrowings.history') }}" class="text-xs text-blue-600 hover:underline font-semibold">View Full History & Receipts →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($myActiveBorrowings as $borrowing)
                <div class="bg-white border border-slate-200 rounded-xl p-5 flex space-x-4 items-start shadow-sm">
                    <img src="{{ $borrowing->book->cover_url }}" alt="{{ $borrowing->book->title }}" class="w-20 h-28 object-cover rounded-lg border border-slate-200 shadow-sm flex-shrink-0">
                    <div class="flex-grow">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                @if($borrowing->status === 'pending') bg-amber-100 text-amber-800 border border-amber-200
                                @else bg-blue-100 text-blue-800 border border-blue-200 @endif">
                                {{ $borrowing->status === 'approved' && $borrowing->payment_status === 'unpaid' ? 'Approved (Payment Required)' : $borrowing->status }}
                            </span>
                            @if($borrowing->due_at)
                                <span class="text-xs text-slate-500">Due: <strong class="{{ $borrowing->due_at->isPast() ? 'text-red-600 font-bold' : 'text-slate-800' }}">{{ $borrowing->due_at->format('M d, Y') }}</strong></span>
                            @endif
                        </div>
                        <h3 class="font-bold text-slate-900 text-base mt-2 line-clamp-1 font-heading">{{ $borrowing->book->title }}</h3>
                        <p class="text-xs text-slate-500 mb-3">By {{ $borrowing->book->author }}</p>

                        @if($borrowing->fine_amount > 0 && $borrowing->payment_status === 'unpaid')
                            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                                <span class="text-xs text-red-600 font-bold">Fee Due: ${{ number_format($borrowing->fine_amount, 2) }}</span>
                                <a href="{{ route('payway.checkout', $borrowing->id) }}" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg shadow-sm transition inline-flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    Pay Fee via PayWay
                                </a>
                            </div>
                        @else
                            <a href="{{ route('receipts.show', $borrowing->id) }}" class="inline-flex items-center text-xs text-blue-600 hover:underline font-semibold mt-1">
                                View Borrowing Receipt →
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-2 bg-white border border-slate-200 rounded-xl p-8 text-center text-slate-500 shadow-sm">
                    <p class="text-sm mb-3">You do not have any active book loans.</p>
                    <a href="{{ route('books.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg shadow-sm">Browse Catalog to Borrow</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Featured Books Preview -->
    <div>
        <h2 class="text-lg font-bold text-slate-900 font-heading mb-4">Featured Library Books</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-4">
            @foreach($featuredBooks as $book)
                <a href="{{ route('books.show', $book->id) }}" class="bg-white border border-slate-200 rounded-xl p-3 hover:border-blue-400 transition group flex flex-col h-full shadow-sm">
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-36 object-cover rounded-lg border border-slate-200 mb-2.5 group-hover:scale-105 transition duration-200">
                    <div class="text-xs font-bold text-slate-900 group-hover:text-blue-600 transition line-clamp-2 leading-snug font-heading">{{ $book->title }}</div>
                    <div class="text-[11px] text-slate-500 mt-1 line-clamp-1">{{ $book->author }}</div>
                    <div class="mt-auto pt-2 text-[10px] font-semibold text-emerald-600 flex items-center justify-between">
                        <span>{{ $book->available_quantity }} Available</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</x-layout>
