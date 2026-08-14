<x-layout>
    <x-slot:title>Librarian Workspace - Library Management System</x-slot:title>

    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 font-heading">Librarian Workspace</h1>
                <p class="text-slate-500 text-sm mt-0.5">Manage book catalog, approve borrowing requests, and record returns</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('books.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add New Book
                </a>
                <a href="{{ route('categories.create') }}" class="inline-flex items-center px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-lg border border-slate-300 shadow-sm transition">
                    Add Category
                </a>
            </div>
        </div>
    </x-slot:header>

    <!-- Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Pending Approvals -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pending Approvals</div>
                    <div class="text-3xl font-bold text-amber-600 font-heading mt-1">{{ $pendingBorrowings }}</div>
                    <div class="text-xs text-slate-500 mt-1">Awaiting Librarian Action</div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Active Borrowings -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Active Borrowed</div>
                    <div class="text-3xl font-bold text-blue-600 font-heading mt-1">{{ $activeBorrowings }}</div>
                    <div class="text-xs text-slate-500 mt-1">Currently Out with Students</div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
            </div>
        </div>

        <!-- Overdue -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Overdue Books</div>
                    <div class="text-3xl font-bold text-red-600 font-heading mt-1">{{ $overdueBorrowings }}</div>
                    <div class="text-xs text-red-600 font-medium mt-1">Past Return Due Date</div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-red-50 border border-red-100 flex items-center justify-center text-red-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
        </div>

        <!-- Total Books Count -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Book Inventory</div>
                    <div class="text-3xl font-bold text-emerald-600 font-heading mt-1">{{ $totalBooks }}</div>
                    <div class="text-xs text-slate-500 mt-1">{{ $totalCategories }} Categories</div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
            </div>
        </div>

    </div>

    <!-- Recent Borrowing Requests Section -->
    <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-lg font-bold text-slate-900 font-heading">Recent Borrowing Activity</h2>
                <p class="text-xs text-slate-500">Approve requests and manage active book loans</p>
            </div>
            <a href="{{ route('borrowings.index') }}" class="text-xs text-blue-600 hover:underline font-semibold">View All Requests →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="text-xs uppercase text-slate-500 bg-slate-50 border-b border-slate-200">
                        <th class="p-3">Student</th>
                        <th class="p-3">Book Title</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Borrowed / Due</th>
                        <th class="p-3 text-right">Quick Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($recentRequests as $b)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3">
                                <div class="font-semibold text-slate-900">{{ $b->user->name }}</div>
                                <div class="text-xs text-slate-500">ID: {{ $b->user->student_id ?? 'N/A' }}</div>
                            </td>
                            <td class="p-3">
                                <div class="font-medium text-slate-800 line-clamp-1">{{ $b->book->title }}</div>
                                <div class="text-xs text-slate-500">ISBN: {{ $b->book->isbn }}</div>
                            </td>
                            <td class="p-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider
                                    @if($b->status === 'pending') bg-amber-100 text-amber-800 border border-amber-200
                                    @elseif($b->status === 'approved') bg-blue-100 text-blue-800 border border-blue-200
                                    @elseif($b->status === 'returned') bg-emerald-100 text-emerald-800 border border-emerald-200
                                    @else bg-red-100 text-red-800 border border-red-200 @endif">
                                    {{ $b->status }}
                                </span>
                            </td>
                            <td class="p-3 text-xs text-slate-600">
                                @if($b->borrowed_at)
                                    <div>Borrowed: {{ $b->borrowed_at->format('M d, Y') }}</div>
                                    <div>Due: <span class="{{ $b->due_at && $b->due_at->isPast() && $b->status === 'approved' ? 'text-red-600 font-bold' : '' }}">{{ $b->due_at ? $b->due_at->format('M d, Y') : '-' }}</span></div>
                                @else
                                    <span class="text-slate-400">Awaiting Approval</span>
                                @endif
                            </td>
                            <td class="p-3 text-right space-x-2">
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
                                    <span class="text-xs text-slate-400">Completed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-slate-500">No borrowing records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
