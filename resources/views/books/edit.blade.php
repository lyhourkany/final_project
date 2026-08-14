<x-layout>
    <x-slot:title>Edit Book - Library System</x-slot:title>

    <div class="max-w-2xl mx-auto my-6 bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
        <div class="mb-6 pb-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900 font-heading">Edit Book Entry</h2>
                <p class="text-slate-500 text-xs mt-0.5">Update book details and cover image</p>
            </div>
            <a href="{{ route('books.index') }}" class="text-xs text-slate-500 hover:text-slate-900">← Back to Catalog</a>
        </div>

        <form method="POST" action="{{ route('books.update', $book->id) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Category -->
            <div>
                <label for="category_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Category Classification</label>
                <select id="category_id" name="category_id" required
                    class="w-full bg-white border @error('category_id') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Title & Author Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="title" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Book Title</label>
                    <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required
                        class="w-full bg-white border @error('title') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('title')
                        <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="author" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Author Name</label>
                    <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" required
                        class="w-full bg-white border @error('author') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('author')
                        <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- ISBN & Quantity Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="isbn" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">ISBN Number</label>
                    <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required
                        class="w-full bg-white border @error('isbn') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('isbn')
                        <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="quantity" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Total Quantity</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', $book->quantity) }}" min="1" required
                        class="w-full bg-white border @error('quantity') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('quantity')
                        <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Current Cover Preview & New Upload -->
            <div>
                <label for="cover_image" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Book Cover Image</label>
                <div class="flex items-center space-x-4 bg-slate-50 border border-slate-300 rounded-lg p-4">
                    <img src="{{ $book->cover_url }}" alt="Current Cover" class="w-16 h-20 object-cover rounded-lg border border-slate-200 shadow-sm">
                    <div class="flex-grow">
                        <input type="file" id="cover_image" name="cover_image" accept="image/*"
                            class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                        <span class="text-[11px] text-slate-500 mt-1 block">Leave empty to keep existing cover image</span>
                    </div>
                </div>
                @error('cover_image')
                    <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Description</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full bg-white border @error('description') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">{{ old('description', $book->description) }}</textarea>
                @error('description')
                    <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-200">
                <a href="{{ route('books.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg border border-slate-300 transition">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Update Book Entry</button>
            </div>
        </form>
    </div>
</x-layout>
