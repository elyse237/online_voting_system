<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    @include('partials.head')
</head>
<body class="min-h-screen bg-blue-50/40 dark:bg-zinc-900">
    {{-- Sidebar --}}
    <flux:sidebar sticky collapsible="always" class="border-r border-blue-100/60 bg-white/90 backdrop-blur-xl dark:border-blue-900/30 dark:bg-zinc-950/90">
        <flux:sidebar.header class="border-b border-blue-100/60 dark:border-blue-900/30">
            <div class="flex items-center gap-3 px-2 py-1">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 shadow-lg shadow-blue-500/30">
                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-blue-900 dark:text-white leading-tight">VoteSystem</p>
                    <p class="text-[10px] text-blue-500 dark:text-blue-400/70">Election Management</p>
                </div>
            </div>
            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav class="mt-3">
            <flux:sidebar.group heading="Overview">
                <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate class="hover:bg-blue-50 dark:hover:bg-blue-900/20 data-[current]:bg-blue-50 dark:data-[current]:bg-blue-900/30 data-[current]:text-blue-700 dark:data-[current]:text-blue-400 data-[current]:font-semibold">
                    Dashboard
                </flux:sidebar.item>
            </flux:sidebar.group>

            <flux:sidebar.group heading="Election Setup">
                <flux:sidebar.item icon="chart-bar-square" :href="route('elections.index')" :current="request()->routeIs('elections.*')" wire:navigate class="hover:bg-blue-50 dark:hover:bg-blue-900/20 data-[current]:bg-blue-50 dark:data-[current]:bg-blue-900/30 data-[current]:text-blue-700 dark:data-[current]:text-blue-400">
                    Elections
                </flux:sidebar.item>
                <flux:sidebar.item icon="list-bullet" :href="route('positions.index')" :current="request()->routeIs('positions.*')" wire:navigate class="hover:bg-blue-50 dark:hover:bg-blue-900/20 data-[current]:bg-blue-50 dark:data-[current]:bg-blue-900/30 data-[current]:text-blue-700 dark:data-[current]:text-blue-400">
                    Positions
                </flux:sidebar.item>
                <flux:sidebar.item icon="identification" :href="route('candidates.index')" :current="request()->routeIs('candidates.*')" wire:navigate class="hover:bg-blue-50 dark:hover:bg-blue-900/20 data-[current]:bg-blue-50 dark:data-[current]:bg-blue-900/30 data-[current]:text-blue-700 dark:data-[current]:text-blue-400">
                    Candidates
                </flux:sidebar.item>
            </flux:sidebar.group>

            <flux:sidebar.group heading="Voting">
                <flux:sidebar.item icon="users" :href="route('voters.index')" :current="request()->routeIs('voters.*')" wire:navigate class="hover:bg-blue-50 dark:hover:bg-blue-900/20 data-[current]:bg-blue-50 dark:data-[current]:bg-blue-900/30 data-[current]:text-blue-700 dark:data-[current]:text-blue-400">
                    Voters
                </flux:sidebar.item>
                <flux:sidebar.item icon="check-circle" :href="route('votes.index')" :current="request()->routeIs('votes.*')" wire:navigate class="hover:bg-blue-50 dark:hover:bg-blue-900/20 data-[current]:bg-blue-50 dark:data-[current]:bg-blue-900/30 data-[current]:text-blue-700 dark:data-[current]:text-blue-400">
                    Votes
                </flux:sidebar.item>
            </flux:sidebar.group>

            <flux:sidebar.group heading="System">
                <flux:sidebar.item icon="cog" :href="route('profile.edit')" :current="request()->routeIs('profile.*')" wire:navigate class="hover:bg-blue-50 dark:hover:bg-blue-900/20 data-[current]:bg-blue-50 dark:data-[current]:bg-blue-900/30 data-[current]:text-blue-700 dark:data-[current]:text-blue-400">
                    Settings
                </flux:sidebar.item>
            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:spacer />

        <div class="border-t border-blue-100/60 dark:border-blue-900/30 p-4">
            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </div>
    </flux:sidebar>

    {{-- Page Content --}}
    <flux:main class="pt-0 px-6 pb-6 lg:px-8 lg:pb-8">
        {{ $slot }}
    </flux:main>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
</body>
</html>
