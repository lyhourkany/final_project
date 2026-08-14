<x-layout>
    <x-slot:title>Create Librarian Account - Admin Panel</x-slot:title>

    <div class="max-w-xl mx-auto my-6 bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
        <div class="mb-6 pb-4 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900 font-heading">Create Librarian Account</h2>
                <p class="text-slate-500 text-xs mt-0.5">Admin privilege: Register login credentials for library staff</p>
            </div>
            <a href="{{ route('librarians.index') }}" class="text-xs text-slate-500 hover:text-slate-900">← Back to Staff List</a>
        </div>

        <form method="POST" action="{{ route('librarians.store') }}" class="space-y-5">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Staff Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. Sophea Chan"
                    class="w-full bg-white border @error('name') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                @error('name')
                    <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email & Phone Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Email Address (Login ID)</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="librarian@library.com"
                        class="w-full bg-white border @error('email') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('email')
                        <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+855 12 345 678"
                        class="w-full bg-white border @error('phone') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('phone')
                        <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Temporary Password -->
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Initial Password</label>
                <input type="password" id="password" name="password" required placeholder="Minimum 8 characters"
                    class="w-full bg-white border @error('password') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                @error('password')
                    <p class="text-red-600 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-200">
                <a href="{{ route('librarians.index') }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg border border-slate-300 transition">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">Create Librarian Account</button>
            </div>
        </form>
    </div>
</x-layout>
