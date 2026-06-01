<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ config('app.name', 'VoteSystem') }} – Secure Online Voting</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    <script defer src="//unpkg.com/alpinejs"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white dark:bg-zinc-950 font-sans antialiased">
    {{-- Navigation --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-xl border-b border-blue-100/50 dark:bg-zinc-950/80 dark:border-blue-900/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 shadow-lg shadow-blue-500/30">
                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-lg font-bold text-blue-900 dark:text-white">Vote<span class="text-blue-600">System</span></span>
                </div>
                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/30 hover:shadow-blue-500/40 hover:from-blue-700 hover:to-blue-800 transition-all duration-200">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-blue-700 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 transition-colors">Log in</a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/30 hover:shadow-blue-500/40 hover:from-blue-700 hover:to-blue-800 transition-all duration-200">Get Started</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="relative overflow-hidden pt-24">
        <div class="hero-gradient absolute inset-0"></div>
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-40"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
            <div class="text-center max-w-4xl mx-auto">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 px-4 py-1.5 mb-8">
                    <span class="flex h-2 w-2 rounded-full bg-green-400 animate-pulse"></span>
                    <span class="text-sm text-white/80 font-medium">Secure &amp; Transparent Voting Platform</span>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-7xl font-bold text-white leading-tight mb-6">
                    Your Voice,<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-blue-100">Your Vote, Your Future</span>
                </h1>
                <p class="text-lg sm:text-xl text-blue-100/80 max-w-2xl mx-auto mb-10 leading-relaxed">
                    A modern, secure, and transparent online voting platform designed for fair and accessible elections. Every vote counts, every voice matters.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-white text-blue-700 px-8 py-3.5 text-base font-semibold shadow-2xl hover:bg-blue-50 transition-all duration-200">Go to Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-white text-blue-700 px-8 py-3.5 text-base font-semibold shadow-2xl hover:bg-blue-50 transition-all duration-200">Get Started Free</a>
                        <a href="#how-it-works" class="inline-flex items-center gap-2 rounded-xl border-2 border-white/30 text-white px-8 py-3.5 text-base font-semibold hover:bg-white/10 transition-all duration-200">Learn More</a>
                    @endauth
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-white dark:from-zinc-950 to-transparent"></div>
    </section>

    {{-- Stats --}}
    <section class="py-16 lg:py-20 bg-white dark:bg-zinc-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $stats = [
                        ['value' => '10,000+', 'label' => 'Active Voters', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                        ['value' => '99.9%', 'label' => 'Uptime Guarantee', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['value' => '50+', 'label' => 'Elections Completed', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                        ['value' => '256-bit', 'label' => 'Encryption', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                    ];
                @endphp
                @foreach ($stats as $stat)
                    <div class="relative group">
                        <div class="glass-card rounded-2xl p-6 text-center feature-card">
                            <div class="flex justify-center mb-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 shadow-lg shadow-blue-500/25 group-hover:scale-110 transition-transform duration-300">
                                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/></svg>
                                </div>
                            </div>
                            <p class="text-3xl font-bold text-blue-900 dark:text-white mb-1">{{ $stat['value'] }}</p>
                            <p class="text-sm text-blue-500/70">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- How It Works --}}
    <section id="how-it-works" class="py-16 lg:py-20 bg-blue-50/40 dark:bg-zinc-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 dark:bg-blue-900/30 px-4 py-1.5 mb-4">
                    <span class="text-sm font-medium text-blue-700 dark:text-blue-400">Simple Process</span>
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-blue-900 dark:text-white mb-4">How It Works</h2>
                <p class="text-blue-500/70 max-w-2xl mx-auto">Three simple steps to cast your vote securely</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @php
                    $steps = [
                        ['num' => '01', 'title' => 'Register', 'desc' => 'Create your account with your email and verify your identity. It takes less than 2 minutes.', 'icon' => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z'],
                        ['num' => '02', 'title' => 'Review Candidates', 'desc' => 'Browse through candidate profiles, their manifestos, and positions to make an informed choice.', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                        ['num' => '03', 'title' => 'Vote & Verify', 'desc' => 'Cast your vote securely with end-to-end encryption. Get a confirmation and track the live results.', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ];
                @endphp
                @foreach ($steps as $i => $step)
                    <div class="relative">
                        @if (!$loop->last)
                            <div class="hidden md:block absolute top-16 left-[60%] w-[80%] h-0.5 bg-gradient-to-r from-blue-200 to-blue-300 dark:from-blue-800 dark:to-blue-700"></div>
                        @endif
                        <div class="glass-card rounded-2xl p-8 text-center feature-card">
                            <div class="flex justify-center mb-6">
                                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 shadow-lg shadow-blue-500/30 text-white text-xl font-bold">
                                    {{ $step['num'] }}
                                </div>
                            </div>
                            <div class="flex justify-center mb-4">
                                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/></svg>
                                </div>
                            </div>
                            <h3 class="text-lg font-semibold text-blue-900 dark:text-white mb-2">{{ $step['title'] }}</h3>
                            <p class="text-sm text-blue-500/70 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Security Section --}}
    <section class="py-16 lg:py-20 bg-white dark:bg-zinc-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 dark:bg-blue-900/30 px-4 py-1.5 mb-4">
                        <span class="text-sm font-medium text-blue-700 dark:text-blue-400">Enterprise Security</span>
                    </span>
                    <h2 class="text-3xl sm:text-4xl font-bold text-blue-900 dark:text-white mb-6">Security First,<br>Always</h2>
                    <p class="text-blue-500/70 mb-8 leading-relaxed">
                        Our platform uses bank-level encryption and security protocols to ensure every vote is protected, every identity is verified, and every result is accurate.
                    </p>
                    <div class="space-y-4">
                        @php
                            $features = [
                                ['title' => 'End-to-End Encryption', 'desc' => 'Votes are encrypted from the moment they are cast until final tally', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                                ['title' => 'Identity Verification', 'desc' => 'Multi-factor authentication ensures only authorized voters participate', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                                ['title' => 'Audit Trail', 'desc' => 'Complete transparency with verifiable audit logs and result verification', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                            ];
                        @endphp
                        @foreach ($features as $f)
                            <div class="flex items-start gap-4">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $f['icon'] }}"/></svg>
                                </div>
                                <div>
                                    <p class="font-medium text-blue-900 dark:text-white">{{ $f['title'] }}</p>
                                    <p class="text-sm text-blue-500/70">{{ $f['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="relative">
                    <div class="glass-card rounded-3xl p-8 lg:p-10">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="flex h-3 w-3 rounded-full bg-red-400"></div>
                            <div class="flex h-3 w-3 rounded-full bg-yellow-400"></div>
                            <div class="flex h-3 w-3 rounded-full bg-green-400"></div>
                        </div>
                        <div class="space-y-4 font-mono text-sm">
                            <div class="flex items-center gap-2 text-green-600 dark:text-green-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>SSL/TLS Encryption: Active</span>
                            </div>
                            <div class="flex items-center gap-2 text-green-600 dark:text-green-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>2FA Authentication: Enabled</span>
                            </div>
                            <div class="flex items-center gap-2 text-green-600 dark:text-green-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Vote Encryption: AES-256</span>
                            </div>
                            <div class="flex items-center gap-2 text-green-600 dark:text-green-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Audit Logging: Comprehensive</span>
                            </div>
                            <div class="flex items-center gap-2 text-green-600 dark:text-green-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Rate Limiting: Active</span>
                            </div>
                            <div class="mt-4 pt-4 border-t border-blue-100 dark:border-blue-900/30">
                                <div class="flex items-center gap-2 text-blue-600 dark:text-blue-400">
                                    <svg class="h-4 w-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    <span>System Status: All Systems Operational</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="py-16 lg:py-20 bg-blue-50/40 dark:bg-zinc-900/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="inline-flex items-center gap-2 rounded-full bg-blue-100 dark:bg-blue-900/30 px-4 py-1.5 mb-4">
                    <span class="text-sm font-medium text-blue-700 dark:text-blue-400">Testimonials</span>
                </span>
                <h2 class="text-3xl sm:text-4xl font-bold text-blue-900 dark:text-white mb-4">Trusted by Thousands</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @php
                    $testimonials = [
                        ['quote' => 'This platform made our university elections transparent and efficient. The real-time results feature was incredible.', 'name' => 'Dr. Sarah Johnson', 'title' => 'University Dean'],
                        ['quote' => 'The security measures give us confidence that every vote is counted accurately. A game-changer for our organization.', 'name' => 'Mark Williams', 'title' => 'NGO Director'],
                        ['quote' => 'Setting up and running the election was incredibly smooth. The interface is intuitive and the support is excellent.', 'name' => 'Emily Chen', 'title' => 'Student Council President'],
                    ];
                @endphp
                @foreach ($testimonials as $t)
                    <div class="glass-card rounded-2xl p-8 feature-card">
                        <div class="flex gap-1 mb-4">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="h-5 w-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-blue-500/80 dark:text-blue-300/80 mb-6 leading-relaxed">"{{ $t['quote'] }}"</p>
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-blue-700 text-white text-sm font-bold">
                                {{ implode('', array_map(fn($w) => $w[0], explode(' ', $t['name']))) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-blue-900 dark:text-white">{{ $t['name'] }}</p>
                                <p class="text-xs text-blue-500/70">{{ $t['title'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-16 lg:py-20 bg-white dark:bg-zinc-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl hero-gradient p-10 lg:p-16 text-center">
                <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-30"></div>
                <div class="relative">
                    <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Ready to Make a Difference?</h2>
                    <p class="text-blue-100/80 max-w-2xl mx-auto mb-8">Join thousands of voters who trust our platform for secure, transparent, and accessible elections.</p>
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-white text-blue-700 px-8 py-3.5 text-base font-semibold shadow-2xl hover:bg-blue-50 transition-all duration-200">Go to Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-white text-blue-700 px-8 py-3.5 text-base font-semibold shadow-2xl hover:bg-blue-50 transition-all duration-200">Create Your Account</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-blue-950 dark:bg-black text-blue-100/60 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-10">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg">
                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <span class="text-lg font-bold text-white">VoteSystem</span>
                    </div>
                    <p class="text-sm leading-relaxed max-w-md">A modern, secure online voting platform designed for transparent and accessible elections. Every vote counts, every voice matters.</p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Platform</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">How It Works</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Security</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Features</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Pricing</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Support</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">Help Center</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Documentation</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-blue-900/50 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm">
                <p>&copy; {{ date('Y') }} VoteSystem. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white transition-colors">Terms</a>
                    <a href="#" class="hover:text-white transition-colors">Privacy</a>
                    <a href="#" class="hover:text-white transition-colors">Cookies</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
