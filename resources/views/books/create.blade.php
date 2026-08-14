<x-layout>
    <x-slot:title>Upload Book - Library Management System</x-slot:title>

    <div class="max-w-2xl mx-auto my-6 bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
        <div class="mb-6 pb-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900 font-heading">Upload New Book Entry</h2>
                <p class="text-slate-500 text-xs mt-0.5">Add a new textbook to the library catalog with cover image</p>
            </div>
            <a href="{{ route('books.index') }}" class="text-xs text-slate-500 hover:text-slate-900 font-medium">← Back to Catalog</a>
        </div>

        <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Category Field -->
            <div>
                <label for="category_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Category Classification</label>
                <select id="category_id" name="category_id" required
                    class="w-full bg-white border @error('category_id') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    <option value="">Select Category...</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $selectedCategory ?? '') == $category->id ? 'selected' : '' }}>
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
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required placeholder="e.g. Clean Code: A Handbook of Agile Software Craftsmanship"
                        class="w-full bg-white border @error('title') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('title')
                        <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="author" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Author Name</label>
                    <input type="text" id="author" name="author" value="{{ old('author') }}" required placeholder="e.g. Robert C. Martin"
                        class="w-full bg-white border @error('author') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('author')
                        <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- ISBN & Quantity Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="isbn" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">ISBN Number</label>
                    <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}" required placeholder="e.g. 978-0132350884"
                        class="w-full bg-white border @error('isbn') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('isbn')
                        <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="quantity" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Initial Stock Quantity</label>
                    <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" min="1" required
                        class="w-full bg-white border @error('quantity') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('quantity')
                        <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Cover Image File Upload with Preview -->
            <div>
                <label for="cover_image" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Book Cover Image (JPG, PNG, WEBP - Max 2MB)</label>
                <div class="bg-slate-50 border border-slate-300 border-dashed rounded-xl p-5 text-center flex flex-col items-center justify-center space-y-3">
                    <div id="image_preview_container" class="hidden w-32 h-44 rounded-lg overflow-hidden border border-slate-200 shadow-sm relative group bg-white">
                        <img id="image_preview" src="#" alt="Cover Preview" class="w-full h-full object-cover">
                    </div>
                    <div id="upload_prompt" class="flex flex-col items-center">
                        <svg class="w-8 h-8 text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-xs text-slate-600 font-medium">Select image file for book cover illustration</p>
                    </div>
                    <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/jpg,image/webp"
                        class="block w-full max-w-xs text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                </div>
                @error('cover_image')
                    <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Book Description / Synopsis</label>
                <textarea id="description" name="description" rows="4" placeholder="Enter book summary or table of contents overview..."
                    class="w-full bg-white border @error('description') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-200">
                <a href="{{ route('books.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg border border-slate-300 transition">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition flex items-center">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Save & Upload Book
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('cover_image').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('image_preview').src = e.target.result;
                    document.getElementById('image_preview_container').classList.remove('hidden');
                    document.getElementById('upload_prompt').classList.add('hidden');
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</x-layout>
