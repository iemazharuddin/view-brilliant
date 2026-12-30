<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - View Brilliant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<style>
    html{
        scrollbar-width:none;
    }
    </style>
<body class="min-h-screen flex items-center justify-center bg-[#071a33] px-4 py-6 font-sans">

    <main class="w-full max-w-[290px]">

        <!-- Brand -->
        <div class="mb-4 text-center">
            <h2 class="text-base font-extrabold text-white">VIEW <span class="text-blue-400">BRILLIANT</span></h2>
            <p class="text-[10px] text-blue-200">IT Solutions</p>
        </div>

        <!-- Card -->
        <div class="rounded-xl bg-white p-4 shadow-2xl">
            <h1 class="text-center text-lg font-bold text-[#0d2a50]">Create account</h1>
            <p class="mb-4 text-center text-[11px] text-slate-500">Register to get started</p>

            @php
                $input = 'h-9 w-full rounded-lg border border-slate-200 bg-slate-50 px-3 text-xs text-slate-800 outline-none focus:border-blue-600 focus:bg-white focus:ring-2 focus:ring-blue-600/20';
                $label = 'mb-1 block text-[11px] font-semibold text-slate-700';
            @endphp

            <form method="POST" action="{{ route('register') }}" class="space-y-3">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="{{ $label }}">Full name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                           required autofocus autocomplete="name" placeholder="Enter your full name" class="{{ $input }}">
                    @error('name')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="{{ $label }}">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                           required autocomplete="username" placeholder="Enter your email" class="{{ $input }}">
                    @error('email')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="{{ $label }}">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password"
                               required autocomplete="new-password" placeholder="Create a password" class="{{ $input }} pr-12">
                        <button type="button" data-toggle="password"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-[10px] font-semibold text-slate-500 hover:text-blue-600">Show</button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm password -->
                <div>
                    <label for="password_confirmation" class="{{ $label }}">Confirm password</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               required autocomplete="new-password" placeholder="Confirm your password" class="{{ $input }} pr-12">
                        <button type="button" data-toggle="password_confirmation"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-[10px] font-semibold text-slate-500 hover:text-blue-600">Show</button>
                    </div>
                    @error('password_confirmation')
                        <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="h-9 w-full rounded-lg bg-blue-600 text-xs font-bold text-white transition hover:bg-blue-700 focus-visible:ring-2 focus-visible:ring-blue-400 focus-visible:ring-offset-2">
                    Create account
                </button>
            </form>

            <p class="mt-3 border-t border-slate-100 pt-3 text-center text-[11px] text-slate-500">
                Already have an account?
                <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Sign in</a>
            </p>
        </div>

        <p class="mt-3 text-center text-[10px] text-blue-100/60">&copy; {{ date('Y') }} View Brilliant. All rights reserved.</p>
    </main>

    <script>
        document.querySelectorAll('[data-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                const input = document.getElementById(button.dataset.toggle);
                const hidden = input.type === 'password';
                input.type = hidden ? 'text' : 'password';
                button.textContent = hidden ? 'Hide' : 'Show';
            });
        });
    </script>
</body>
</html>