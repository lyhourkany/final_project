<x-layout>
    <x-slot:title>Book Catalog - Library System</x-slot:title>

    <x-slot:header>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 font-heading">Library Book Catalog</h1>
                <p class="text-slate-500 text-sm mt-0.5">Browse computer science textbooks, click any book to view details & borrow</p>
            </div>
            @if(Auth::user()->isAdmin() || Auth::user()->isLibrarian())
                <a href="{{ route('books.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Upload New Book
                </a>
            @endif
        </div>
    </x-slot:header>

    <!-- Search & Filter Controls -->
    <div class="mb-8 bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
        <form method="GET" action="{{ route('books.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search Text -->
            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Search Keywords</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search by book title, author, or ISBN..."
                    class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
            </div>

            <!-- Category Filter -->
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-600 mb-1">Filter Category</label>
                <select name="category_id" class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Submit Buttons -->
            <div class="flex items-end space-x-2">
                <button type="submit" class="flex-grow py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                    Filter Results
                </button>
                @if($search || $categoryId)
                    <a href="{{ route('books.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-lg border border-slate-300 transition">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Book Grid Display -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-8">
        @forelse($books as $book)
            <div class="bg-white border border-slate-200 rounded-xl p-4 flex flex-col h-full hover:border-blue-400 hover:shadow-md transition group shadow-sm">
                
                <!-- Clickable Book Cover -->
                <a href="{{ route('books.show', $book->id) }}" class="relative block mb-3 overflow-hidden rounded-lg bg-slate-100 aspect-[3/4] border border-slate-200 group-hover:opacity-95 transition">
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    
                    <!-- Availability Pill Badge -->
                    <div class="absolute top-2.5 right-2.5">
                        @if($book->available_quantity > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-600 text-white shadow-sm">
                                {{ $book->available_quantity }} Available
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-600 text-white shadow-sm">
                                Out of Stock
                            </span>
                        @endif
                    </div>
                </a>

                <!-- Clickable Title & Meta -->
                <span class="text-[11px] font-semibold text-blue-600 uppercase tracking-wider mb-1">{{ $book->category->name }}</span>
                <a href="{{ route('books.show', $book->id) }}" class="font-bold text-slate-900 text-base font-heading line-clamp-2 leading-tight mb-1 hover:text-blue-600 transition">
                    {{ $book->title }}
                </a>
                <p class="text-xs text-slate-500 mb-2">Author: <span class="text-slate-800 font-medium">{{ $book->author }}</span></p>
                <div class="text-[11px] font-mono text-slate-400 mb-3">ISBN: {{ $book->isbn }}</div>

                <!-- Action Button at Card Bottom -->
                <div class="mt-auto pt-3 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('books.show', $book->id) }}" class="text-xs text-slate-600 hover:text-blue-600 font-semibold flex items-center">
                        View Book →
                    </a>

                    @if(Auth::user()->isStudent())
                        @if($book->available_quantity > 0)
                            <form method="POST" action="{{ route('borrowings.store') }}">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <button type="submit" class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition flex items-center">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Borrow
                                </button>
                            </form>
                        @endif
                    @endif

                    @if(Auth::user()->isAdmin() || Auth::user()->isLibrarian())
                        <div class="flex space-x-1">
                            <a href="{{ route('books.edit', $book->id) }}" class="p-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 transition" title="Edit Book">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('books.destroy', $book->id) }}" onsubmit="return confirm('Delete this book entry?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 transition" title="Delete Book">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <div class="col-span-full bg-white border border-slate-200 rounded-xl p-12 text-center text-slate-500 shadow-sm">
                <svg class="w-12 h-12 mx-auto mb-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <p class="text-base font-semibold text-slate-800 mb-1">No Books Found</p>
                <p class="text-xs text-slate-500">Try searching for a different keyword or resetting your category filter.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination Links -->
    @if($books->hasPages())
        <div class="p-4 bg-white border border-slate-200 rounded-xl shadow-sm">
            {{ $books->links() }}
        </div>
    @endif
</x-layout>
