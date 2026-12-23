<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <title>Owner Sign In — Portfolio Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-thu-white.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f8fafc] text-slate-800 dark:bg-[#0f172a] dark:text-slate-200 antialiased min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md space-y-6">
        <!-- Brand Header -->
        <div class="text-center space-y-3">
            <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-3 font-mono text-lg font-bold text-slate-900 dark:text-white">
                <div class="h-9 w-9 flex items-center justify-center">
                    <img src="{{ asset('images/logo-thu-white.png') }}" alt="THU Logo" class="h-full w-full object-contain hidden dark:block">
                    <img src="{{ asset('images/logo-thu-dark.png') }}" alt="THU Logo" class="h-full w-full object-contain block dark:hidden">
                </div>
                <span>tamara.hanum</span>
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            </a>
            <p class="font-mono text-xs text-slate-500 dark:text-slate-400">
                Owner Login · Portfolio Content Management
            </p>
        </div>

        <!-- Login Card -->
        <div class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 shadow-lg space-y-6">
            @if ($errors->any())
                <div class="p-3.5 rounded-xl bg-red-50 dark:bg-red-950/50 border border-red-500/30 text-red-600 dark:text-red-400 font-mono text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4 font-mono text-xs">
                @csrf

                <div class="space-y-1.5">
                    <label for="email" class="block font-semibold text-slate-700 dark:text-slate-300">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="tamarahanumu@gmail.com"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>

                <div class="space-y-1.5">
                    <label for="password" class="block font-semibold text-slate-700 dark:text-slate-300">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password"
                           placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white focus:outline-none focus:border-emerald-500">
                </div>

                <label class="flex items-center gap-2 text-slate-600 dark:text-slate-400 cursor-pointer pt-1">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 dark:border-slate-700 text-emerald-600 focus:ring-emerald-500">
                    <span>Keep me signed in</span>
                </label>

                <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold transition-colors shadow-sm cursor-pointer">
                    Sign In to Dashboard →
                </button>
            </form>
        </div>

        <div class="text-center">
            <a href="{{ route('portfolio.index') }}" class="font-mono text-xs text-slate-500 hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400 transition-colors">
                ← Back to Public Portfolio
            </a>
        </div>
    </div>

</body>
</html>
