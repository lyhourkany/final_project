<x-layout>
    <x-slot:title>Manage Librarians - Admin Panel</x-slot:title>

    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 font-heading">Librarian Staff Management</h1>
                <p class="text-slate-500 text-sm mt-0.5">Administrator privilege: create accounts, update info, and toggle active status</p>
            </div>
            <a href="{{ route('librarians.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Librarian
            </a>
        </div>
    </x-slot:header>

    <!-- Search bar -->
    <div class="mb-6 bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
        <form method="GET" action="{{ route('librarians.index') }}" class="flex gap-3">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search librarians by name, email, or phone..."
                class="flex-grow bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
            <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg border border-slate-300 transition">
                Search
            </button>
            @if($search)
                <a href="{{ route('librarians.index') }}" class="px-4 py-2 bg-white hover:bg-slate-100 text-slate-500 text-sm font-semibold rounded-lg border border-slate-200 transition">Clear</a>
            @endif
        </form>
    </div>

    <!-- Librarians Table -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4">Staff Name</th>
                        <th class="p-4">Email Address</th>
                        <th class="p-4">Phone Number</th>
                        <th class="p-4">Account Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($librarians as $librarian)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-4 font-bold text-slate-900">{{ $librarian->name }}</td>
                            <td class="p-4 text-slate-600">{{ $librarian->email }}</td>
                            <td class="p-4 text-slate-500 text-xs">{{ $librarian->phone ?? 'N/A' }}</td>
                            <td class="p-4">
                                @if($librarian->is_active)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        Active
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800 border border-red-200">
                                        Disabled (Records Kept)
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('librarians.edit', $librarian->id) }}" class="px-3 py-1.5 text-xs font-semibold text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-lg border border-slate-300 transition">
                                    Edit Info
                                </a>
                                
                                <form method="POST" action="{{ route('librarians.toggle-status', $librarian->id) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 text-xs font-semibold rounded-lg border transition {{ $librarian->is_active ? 'border-red-200 text-red-700 bg-red-50 hover:bg-red-100' : 'border-emerald-200 text-emerald-700 bg-emerald-50 hover:bg-emerald-100' }}">
                                        {{ $librarian->is_active ? 'Disable Account' : 'Re-enable Account' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-500">No librarian staff found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($librarians->hasPages())
            <div class="p-4 bg-white border-t border-slate-200">
                {{ $librarians->links() }}
            </div>
        @endif
    </div>
</x-layout>
