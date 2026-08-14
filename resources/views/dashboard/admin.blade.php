<x-layout>
    <x-slot:title>Admin Dashboard - Library System</x-slot:title>
    
    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 font-heading">Administrator Dashboard</h1>
                <p class="text-slate-500 text-sm mt-0.5">Control center for managing librarians, students, and system records</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('librarians.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Create Librarian Account
                </a>
            </div>
        </div>
    </x-slot:header>

    <!-- Stats Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Total Librarians -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Librarians</div>
                    <div class="text-3xl font-bold text-slate-900 font-heading mt-1">{{ $totalLibrarians }}</div>
                    <div class="text-xs text-slate-600 mt-1">
                        <span class="text-emerald-600 font-semibold">{{ $activeLibrarians }} Active</span> • 
                        <span class="text-red-600 font-semibold">{{ $disabledLibrarians }} Disabled</span>
                    </div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
        </div>

        <!-- Registered Students -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Students</div>
                    <div class="text-3xl font-bold text-slate-900 font-heading mt-1">{{ $totalStudents }}</div>
                    <div class="text-xs text-emerald-600 mt-1 font-medium">Registered Borrowers</div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                </div>
            </div>
        </div>

        <!-- Total Books -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Books</div>
                    <div class="text-3xl font-bold text-slate-900 font-heading mt-1">{{ $totalBooks }}</div>
                    <div class="text-xs text-blue-600 mt-1 font-medium">{{ $totalCategories }} Categories</div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
            </div>
        </div>

        <!-- Fines Collected -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">PayWay Fines Collected</div>
                    <div class="text-3xl font-bold text-emerald-600 font-heading mt-1">${{ number_format($totalFinesCollected, 2) }}</div>
                    <div class="text-xs text-slate-500 mt-1">Paid Library Fines</div>
                </div>
                <div class="w-12 h-12 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick Action Links & Recent Librarians Table -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Quick Management Actions -->
        <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900 font-heading mb-4">Admin Controls</h2>
            
            <div class="space-y-3">
                <a href="{{ route('books.create') }}" class="flex items-center justify-between p-3.5 bg-blue-50/60 hover:bg-blue-100/80 border border-blue-200 rounded-lg transition group">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded bg-blue-600 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                            +BK
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900 group-hover:text-blue-700 transition">Upload New Book</div>
                            <div class="text-xs text-slate-500">Add a new textbook entry with cover image</div>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <a href="{{ route('librarians.index') }}" class="flex items-center justify-between p-3.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-lg transition group">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-xs">
                            LB
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900 group-hover:text-blue-600 transition">Manage Librarians</div>
                            <div class="text-xs text-slate-500">Create, edit, or disable staff accounts</div>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <a href="{{ route('books.index') }}" class="flex items-center justify-between p-3.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-lg transition group">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-xs">
                            BK
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900 group-hover:text-blue-600 transition">Books & Categories</div>
                            <div class="text-xs text-slate-500">Manage catalog inventory & uploads</div>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>

                <a href="{{ route('borrowings.index') }}" class="flex items-center justify-between p-3.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-lg transition group">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs">
                            BR
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-slate-900 group-hover:text-blue-600 transition">Borrowing System</div>
                            <div class="text-xs text-slate-500">View approvals, returns & fines</div>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <!-- Right: Recent Librarians Overview -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900 font-heading">Librarian Staff</h2>
                <a href="{{ route('librarians.index') }}" class="text-xs text-blue-600 hover:underline font-semibold">View All →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="text-xs uppercase text-slate-500 bg-slate-50 border-b border-slate-200">
                            <th class="p-3">Name</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Phone</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($recentLibrarians as $lib)
                            <tr class="hover:bg-slate-50/70">
                                <td class="p-3 font-semibold text-slate-900">{{ $lib->name }}</td>
                                <td class="p-3 text-slate-600">{{ $lib->email }}</td>
                                <td class="p-3 text-slate-500 text-xs">{{ $lib->phone ?? 'N/A' }}</td>
                                <td class="p-3">
                                    @if($lib->is_active)
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">Active</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-200">Disabled</span>
                                    @endif
                                </td>
                                <td class="p-3 text-right">
                                    <form method="POST" action="{{ route('librarians.toggle-status', $lib->id) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold px-2.5 py-1 rounded-lg border transition {{ $lib->is_active ? 'border-red-200 text-red-700 bg-red-50 hover:bg-red-100' : 'border-emerald-200 text-emerald-700 bg-emerald-50 hover:bg-emerald-100' }}">
                                            {{ $lib->is_active ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-4 text-center text-slate-500">No librarian accounts created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-layout>
