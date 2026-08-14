<x-layout>
    <x-slot:title>Create Category - Library Management System</x-slot:title>

    <div class="max-w-xl mx-auto my-6 bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
        <div class="mb-6 pb-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900 font-heading">Add New Category</h2>
                <p class="text-slate-500 text-xs mt-0.5">Define a new classification for library books</p>
            </div>
            <a href="{{ route('categories.index') }}" class="text-xs text-slate-500 hover:text-slate-900">← Back to List</a>
        </div>

        <form method="POST" action="{{ route('categories.store') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Category Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Software Architecture"
                    class="w-full bg-white border @error('name') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                @error('name')
                    <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Description</label>
                <textarea id="description" name="description" rows="4" placeholder="Brief summary of topics covered in this category..."
                    class="w-full bg-white border @error('description') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-200">
                <a href="{{ route('categories.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg border border-slate-300 transition">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Save Category</button>
            </div>
        </form>
    </div>
</x-layout>
