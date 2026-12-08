<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex, nofollow">

        <title>Verify Your Email — Member Portal | EDAA</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="{{ asset('build/assets/styles.css') }}">
        <script src="{{ asset('build/assets/app.js') }}" defer></script>
    </head>
    <body class="bg-cream font-sans text-ink antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                <div class="flex flex-col items-center">
                    <a href="/" class="focus-ring flex items-center gap-3 rounded-md" aria-label="EDAA Home">
                        <span class="flex h-12 w-12 items-center justify-center rounded-md bg-maroon-700 font-serif text-sm font-bold tracking-wide text-white ring-1 ring-gold-500/60">
                            EDAA
                        </span>
                    </a>
                    <h1 class="mt-6 font-serif text-2xl font-semibold text-navy-950 sm:text-3xl">Verify Your Email</h1>
                </div>

                <div class="mt-8 premium-card p-8">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gold-50 text-gold-600">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                        </svg>
                    </div>

                    <h2 class="mt-6 text-center font-serif text-xl font-semibold text-navy-950">One more step</h2>
                    <p class="mt-3 text-center text-sm text-ink-soft">
                        We sent a verification link to <strong class="text-navy-900">{{ auth()->user()->email }}</strong>.
                        Open it to activate your member portal access.
                    </p>

                    @if (session('status'))
                        <div class="mt-5 rounded-md border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-5 rounded-md border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
                        @csrf
                        <button type="submit" class="focus-ring flex w-full items-center justify-center rounded-md bg-maroon-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-maroon-800 focus:outline-none focus:ring-2 focus:ring-maroon-500 focus:ring-offset-2">
                            Resend Verification Email
                        </button>
                    </form>

                    <form method="POST" action="{{ route('member.logout') }}" class="mt-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="focus-ring flex w-full items-center justify-center rounded-md border border-navy-200 bg-white px-4 py-2.5 text-sm font-medium text-navy-700 shadow-sm transition-colors hover:bg-navy-50 focus:outline-none focus:ring-2 focus:ring-navy-500 focus:ring-offset-2">
                            Sign Out
                        </button>
                    </form>
                </div>

                <p class="mt-8 text-center text-xs text-ink-soft">
                    &copy; {{ date('Y') }} EDAA. All rights reserved.
                </p>
            </div>
        </div>
    </body>
</html>
