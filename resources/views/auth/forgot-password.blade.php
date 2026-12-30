<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - View Brilliant</title>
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
            <h1 class="text-center text-lg font-bold text-[#0d2a50]">Forgot password?</h1>
            <p class="mb-4 mt-1 text-center text-[11px] leading-relaxed text-slate-500">
                Enter your registered email and we will send you a reset link.
            </p>

            <x-auth-session-status class="mb-3 text-xs" :status="session('status')" />

            <form method="POST" action="{{ route('password.email') }}" class="space-y-3">
                @csrf

                <div>
                    <label for="email" class="mb-1 block text-[11px] font-semibold text-slate-700">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           required autofocus autocomplete="username" placeholder="Enter your registered email"
                           class="h-9 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-xs text-slate-800 outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/20">
                    @error('email')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="h-9 w-full rounded-lg bg-blue-600 text-xs font-bold text-white transition hover:bg-blue-700 focus-visible:ring-2 focus-visible:ring-blue-400 focus-visible:ring-offset-2">
                    Send reset link
                </button>
            </form>

            <p class="mt-3 border-t border-slate-100 pt-3 text-center text-[11px] text-slate-500">
                Remember your password?
                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Sign in</a>
            </p>
        </div>

        <p class="mt-3 text-center text-[10px] text-blue-100/60">&copy; {{ date('Y') }} View Brilliant. All rights reserved.</p>
    </main>
</body>
</html>