@php
    $companyName = \App\Models\SiteSetting::get('company_name', 'FirstServe Accounting');
    $tagline = \App\Models\SiteSetting::get('footer_tagline', 'Smart accounting for growing businesses — bookkeeping, payroll and tax handled by a dedicated team.');
    $phone = \App\Models\SiteSetting::get('phone');
    $email = \App\Models\SiteSetting::get('email');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $companyName }}</title>
    <x-favicon-tags />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-slate-900 antialiased">
    <div class="flex min-h-screen">
        {{-- Brand panel (desktop) --}}
        <aside class="relative hidden w-[44%] max-w-xl overflow-hidden bg-navy-950 lg:flex lg:flex-col">
            <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full border border-gold-500/20"></div>
                <div class="absolute -right-10 -top-10 h-52 w-52 rounded-full border border-gold-500/10"></div>
                <div class="absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-navy-800/60 blur-3xl"></div>
                <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 22px 22px;"></div>
            </div>

            <div class="relative flex flex-1 flex-col justify-between p-10 xl:p-14">
                <a href="{{ route('home') }}" class="self-start">
                    <x-brand-mark dark size="h-12 w-auto max-w-[220px]" />
                </a>

                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-gold-500/30 bg-gold-500/10 px-3 py-1 text-xs font-semibold tracking-wide text-gold-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-gold-400"></span>
                        Secure client portal
                    </span>
                    <h2 class="mt-5 text-3xl font-extrabold leading-tight text-white xl:text-4xl">
                        Your finances,<br><span class="text-gold-400">clearly in hand.</span>
                    </h2>
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-navy-200">{{ $tagline }}</p>

                    <ul class="mt-8 space-y-3 text-sm text-navy-100">
                        @foreach (['Track your service requests in real time', 'Manage your plan and billing in one place', 'Talk to a dedicated accounting team'] as $point)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 flex h-5 w-5 flex-none items-center justify-center rounded-full bg-gold-500/15 text-gold-400">
                                    <x-icon icon="check" class="h-3.5 w-3.5" />
                                </span>
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 border-t border-white/10 pt-6 text-xs text-navy-300">
                    @if ($phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="hover:text-gold-300">{{ $phone }}</a>
                    @endif
                    @if ($email)
                        <a href="mailto:{{ $email }}" class="hover:text-gold-300">{{ $email }}</a>
                    @endif
                    <span class="ml-auto">&copy; {{ date('Y') }} {{ $companyName }}</span>
                </div>
            </div>
        </aside>

        {{-- Form side --}}
        <main class="relative flex flex-1 flex-col bg-gradient-to-b from-navy-50 via-white to-white">
            <div class="h-1 w-full bg-gradient-to-r from-navy-900 via-gold-500 to-navy-900 lg:hidden"></div>

            <div class="flex flex-1 flex-col items-center justify-center px-4 py-10 sm:px-6">
                <a href="{{ route('home') }}" class="mb-8 lg:hidden">
                    <x-brand-mark size="h-14 w-auto max-w-[240px]" />
                </a>

                <div class="w-full sm:max-w-md">
                    <div class="rounded-2xl border border-slate-200 bg-white px-6 py-8 shadow-xl shadow-navy-900/5 sm:px-9">
                        <div class="mb-6 h-1 w-10 rounded-full bg-gold-500"></div>
                        {{ $slot }}
                    </div>

                    <div class="mt-6 flex items-center justify-between text-xs">
                        <a href="{{ route('home') }}" class="font-semibold text-slate-400 hover:text-navy-700">&larr; Back to website</a>
                        <span class="inline-flex items-center gap-1.5 text-slate-400">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                            SSL secured
                        </span>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
