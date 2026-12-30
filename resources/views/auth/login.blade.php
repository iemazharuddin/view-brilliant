<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - View Brilliant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#071a33] px-4 py-6 font-sans">

    <main class="w-full max-w-[290px]">

        <!-- Brand -->
        <div class="mb-4 text-center">
            <h2 class="text-base font-extrabold text-white">VIEW <span class="text-blue-400">BRILLIANT</span></h2>
            <p class="text-[10px] text-blue-200">IT Solutions</p>
        </div>

        <!-- Card -->
        <div class="rounded-xl bg-white p-4 shadow-2xl">
            <h1 class="text-center text-lg font-bold text-[#0d2a50]">Welcome back</h1>
            <p class="mb-4 text-center text-[11px] text-slate-500">Sign in to your account</p>

            <x-auth-session-status class="mb-3 text-xs" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-3">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="mb-1 block text-[11px] font-semibold text-slate-700">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           required autofocus autocomplete="username" placeholder="Enter your email"
                           class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-xs text-slate-800 outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/20">
                    @error('email')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <div class="mb-1 flex items-center justify-between">
                        <label for="password" class="text-[11px] font-semibold text-slate-700">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[10px] font-semibold text-blue-600 hover:underline">Forgot password?</a>
                        @endif
                    </div>
                    <div class="relative">
                        <input id="password" type="password" name="password"
                               required autocomplete="current-password" placeholder="Enter your password"
                               class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 pl-3 pr-12 text-xs text-slate-800 outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/20">
                        <button type="button" id="toggle"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-[10px] font-semibold text-slate-500 hover:text-blue-600">Show</button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember -->
                <label class="flex items-center gap-2 text-[11px] text-slate-500">
                    <input type="checkbox" name="remember" class="h-3.5 w-3.5 accent-blue-600">
                    Remember me
                </label>

                <button type="submit"
                        class="h-9 w-full rounded-lg bg-blue-600 text-xs font-bold text-white transition hover:bg-blue-700 focus-visible:ring-2 focus-visible:ring-blue-400 focus-visible:ring-offset-2">
                    Sign in
                </button>
            </form>

            @if (Route::has('register'))
                <p class="mt-3 border-t border-slate-100 pt-3 text-center text-[11px] text-slate-500">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">Create account</a>
                </p>
            @endif
        </div>

        <p class="mt-3 text-center text-[10px] text-blue-100/60">&copy; {{ date('Y') }} View Brilliant. All rights reserved.</p>
    </main>

    <script>
        document.getElementById('toggle').addEventListener('click', function () {
            const input = document.getElementById('password');
            const hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            this.textContent = hidden ? 'Hide' : 'Show';
        });
    </script>
</body>
</html>