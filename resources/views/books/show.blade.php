<x-layout>
    <x-slot:title>{{ $book->title }} - Library System</x-slot:title>

    <div class="max-w-4xl mx-auto my-6 bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
        
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('books.index') }}" class="text-xs text-slate-500 hover:text-slate-900 flex items-center font-medium">
                ← Back to Book Catalog
            </a>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-200">
                {{ $book->category->name }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Book Cover -->
            <div class="md:col-span-1">
                <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-auto object-cover rounded-xl border border-slate-200 shadow-sm">
            </div>

            <!-- Details -->
            <div class="md:col-span-2 flex flex-col">
                <h1 class="text-2xl font-bold text-slate-900 font-heading leading-tight mb-2">{{ $book->title }}</h1>
                <p class="text-slate-500 text-sm mb-4">Author: <span class="text-blue-600 font-semibold">{{ $book->author }}</span></p>

                <div class="grid grid-cols-2 gap-4 p-4 bg-slate-50 rounded-lg border border-slate-200 mb-6 text-xs">
                    <div>
                        <div class="text-slate-500 uppercase tracking-wider font-semibold text-[10px]">ISBN Number</div>
                        <div class="font-mono text-slate-900 font-bold mt-1">{{ $book->isbn }}</div>
                    </div>
                    <div>
                        <div class="text-slate-500 uppercase tracking-wider font-semibold text-[10px]">Stock Availability</div>
                        <div class="mt-1 font-bold {{ $book->available_quantity > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $book->available_quantity }} of {{ $book->quantity }} Copies Available
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Description / Synopsis</h3>
                    <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $book->description ?? 'No description available for this textbook.' }}</p>
                </div>

                <!-- Borrow Action Section -->
                <div class="mt-auto pt-6 border-t border-slate-200">
                    @if(Auth::user()->isStudent())
                        @if(isset($userBorrowing) && $userBorrowing)
                            @if($userBorrowing->status === 'pending')
                                <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-xs flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span class="font-medium">You have requested this book. Awaiting librarian approval.</span>
                                    </div>
                                    <a href="{{ route('borrowings.history') }}" class="font-bold underline">My Requests</a>
                                </div>
                            @elseif($userBorrowing->status === 'approved')
                                <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg text-blue-800 text-xs flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span class="font-medium">You are currently borrowing this book. Due date: <strong>{{ $userBorrowing->due_at ? $userBorrowing->due_at->format('M d, Y') : 'N/A' }}</strong></span>
                                    </div>
                                    <a href="{{ route('borrowings.history') }}" class="font-bold underline">View History</a>
                                </div>
                            @endif
                        @elseif($book->available_quantity > 0)
                            <form method="POST" action="{{ route('borrowings.store') }}" class="w-full">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-lg shadow-sm transition flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    <span>Borrow This Book Now</span>
                                </button>
                            </form>
                        @else
                            <div class="w-full py-3 text-center bg-slate-100 text-red-600 text-xs font-bold rounded-lg border border-slate-200">
                                Book Currently Out of Stock
                            </div>
                        @endif
                    @endif

                    @if(Auth::user()->isAdmin() || Auth::user()->isLibrarian())
                        <div class="flex space-x-3 w-full">
                            <a href="{{ route('books.edit', $book->id) }}" class="flex-1 py-2.5 text-center bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition shadow-sm">
                                Edit Book Details
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</x-layout>
