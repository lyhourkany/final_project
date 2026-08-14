<x-layout>
    <x-slot:title>Login - Library Management System</x-slot:title>

    <div class="max-w-md mx-auto my-12 bg-white border border-slate-200 rounded-xl p-8 shadow-sm">
        <div class="text-center mb-8">
            <div class="w-12 h-12 bg-blue-100 border border-blue-200 rounded-xl flex items-center justify-center mx-auto mb-3 text-blue-600">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457-.39-2.823-1.07-4" />
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 font-heading">Sign In</h2>
            <p class="text-slate-500 text-sm mt-1">Sign in to your Library Management account</p>
        </div>

        <!-- Demo Accounts Box -->
        <div class="mb-6 bg-slate-50 border border-slate-200 rounded-lg p-3 text-xs text-slate-600">
            <div class="font-semibold text-slate-800 mb-1">Demo Accounts for Testing:</div>
            <div class="grid grid-cols-3 gap-2 text-[11px] mt-2">
                <div class="p-1.5 bg-white rounded border border-slate-200">
                    <span class="text-amber-700 font-bold block">Admin</span>
                    admin@library.com
                </div>
                <div class="p-1.5 bg-white rounded border border-slate-200">
                    <span class="text-blue-700 font-bold block">Librarian</span>
                    librarian@library.com
                </div>
                <div class="p-1.5 bg-white rounded border border-slate-200">
                    <span class="text-emerald-700 font-bold block">Student</span>
                    student@library.com
                </div>
            </div>
            <div class="text-[11px] text-slate-500 mt-2">Password: <code class="text-slate-800 bg-slate-200 px-1 py-0.5 rounded font-mono">password</code></div>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="user@example.com"
                    class="w-full bg-white border @error('email') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                @error('email')
                    <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter password"
                    class="w-full bg-white border @error('password') border-red-500 @else border-slate-300 @enderror rounded-lg px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-1 focus:ring-blue-600 transition">
                @error('password')
                    <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                    <span class="ml-2 text-xs">Remember me</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 font-semibold text-white text-sm rounded-lg shadow-sm transition">
                Sign In
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500">
            Don't have a student account? <a href="{{ route('register') }}" class="text-blue-600 hover:underline font-semibold">Register here</a>
        </div>
    </div>
</x-layout>
