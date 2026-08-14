<x-layout>
    <x-slot:title>Student Registration - Library System</x-slot:title>

    <div class="max-w-lg mx-auto my-8 bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
        <div class="text-center mb-6">
            <div class="w-12 h-12 bg-emerald-100 border border-emerald-200 rounded-xl flex items-center justify-center mx-auto mb-3 text-emerald-600">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 font-heading">Student Registration</h2>
            <p class="text-slate-500 text-sm mt-1">Register your student account to borrow library books</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. kany lyhour"
                    class="w-full bg-white border @error('name') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                @error('name')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="student@example.com"
                    class="w-full bg-white border @error('email') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                @error('email')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Student ID & Phone Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="student_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Student ID</label>
                    <input type="text" id="student_id" name="student_id" value="{{ old('student_id') }}" required placeholder="CS-2026-001"
                        class="w-full bg-white border @error('student_id') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('student_id')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="+855 12 345 678"
                        class="w-full bg-white border @error('phone') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                    @error('phone')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Password</label>
                <input type="password" id="password" name="password" required placeholder="Minimum 8 characters"
                    class="w-full bg-white border @error('password') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                @error('password')
                    <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Re-enter password"
                    class="w-full bg-white border border-slate-300 rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full mt-2 py-3 px-4 bg-emerald-600 hover:bg-emerald-700 font-semibold text-white text-sm rounded-lg shadow-sm transition">
                Register Student Account
            </button>
        </form>

        <div class="mt-5 text-center text-xs text-slate-500">
            Already registered? <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-semibold">Sign in</a>
        </div>
    </div>
</x-layout>
