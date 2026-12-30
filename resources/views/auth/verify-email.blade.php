<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - View Brilliant</title>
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
        <div class="rounded-xl bg-white p-4 text-center shadow-2xl">
            <h1 class="text-lg font-bold text-[#0d2a50]">Verify your email</h1>
            <p class="mb-4 mt-1 text-[11px] leading-relaxed text-slate-500">
                Thanks for signing up! Click the link we emailed you to verify your address. Didn't get it? We can send another.
            </p>

            @if (session('status') == 'verification-link-sent')
                <p class="mb-3 rounded-lg bg-green-50 p-2 text-[11px] font-medium text-green-700">
                    A new verification link has been sent to your email address.
                </p>
            @endif

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                        class="h-9 w-full rounded-lg bg-blue-600 text-xs font-bold text-white transition hover:bg-blue-700 focus-visible:ring-2 focus-visible:ring-blue-400 focus-visible:ring-offset-2">
                    Resend verification email
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="mt-3 border-t border-slate-100 pt-3">
                @csrf
                <button type="submit" class="text-[11px] font-bold text-blue-600 hover:underline">Log out</button>
            </form>
        </div>

        <p class="mt-3 text-center text-[10px] text-blue-100/60">&copy; {{ date('Y') }} View Brilliant. All rights reserved.</p>
    </main>
</body>
</html>