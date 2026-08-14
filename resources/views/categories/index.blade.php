<x-layout>
    <x-slot:title>Manage Categories - Library System</x-slot:title>

    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 font-heading">Book Categories</h1>
                <p class="text-slate-500 text-sm mt-0.5">Organize books into computer science subject classifications</p>
            </div>
            <a href="{{ route('categories.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Create Category
            </a>
        </div>
    </x-slot:header>

    <!-- Search bar -->
    <div class="mb-6 bg-white border border-slate-200 rounded-xl p-4 shadow-sm">
        <form method="GET" action="{{ route('categories.index') }}" class="flex gap-3">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search categories by name or description..."
                class="flex-grow bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
            <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg border border-slate-300 transition">
                Search
            </button>
            @if($search)
                <a href="{{ route('categories.index') }}" class="px-4 py-2 bg-white hover:bg-slate-100 text-slate-500 text-sm font-semibold rounded-lg border border-slate-200 transition">Clear</a>
            @endif
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="p-4">Category Name</th>
                        <th class="p-4">Slug</th>
                        <th class="p-4">Description</th>
                        <th class="p-4">Total Books</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-4 font-bold text-slate-900">{{ $category->name }}</td>
                            <td class="p-4 text-xs font-mono text-blue-600">{{ $category->slug }}</td>
                            <td class="p-4 text-slate-600 text-xs max-w-xs truncate">{{ $category->description ?? 'No description provided.' }}</td>
                            <td class="p-4 font-semibold text-emerald-600">
                                <a href="{{ route('books.index', ['category_id' => $category->id]) }}" class="hover:underline">
                                    {{ $category->books_count }} {{ Str::plural('book', $category->books_count) }}
                                </a>
                            </td>
                            <td class="p-4 text-right space-x-1.5">
                                <a href="{{ route('books.create', ['category_id' => $category->id]) }}" class="px-2.5 py-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-sm transition inline-flex items-center" title="Upload new book in {{ $category->name }}">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Add Book
                                </a>
                                <a href="{{ route('categories.edit', $category->id) }}" class="px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-lg border border-slate-300 transition">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('categories.destroy', $category->id) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 rounded-lg border border-red-200 transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-slate-500">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($categories->hasPages())
            <div class="p-4 bg-white border-t border-slate-200">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</x-layout>
