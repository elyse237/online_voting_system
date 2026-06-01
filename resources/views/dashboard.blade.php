<x-layouts::app :title="__('Dashboard')">
    <div class="flex flex-col gap-6">
        {{-- Page Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <flux:heading size="xl" class="text-blue-900 dark:text-white">Election Dashboard</flux:heading>
                <p class="text-sm text-blue-500/70 dark:text-blue-400 mt-1">Real-time overview of the election management system</p>
            </div>
            <div class="flex items-center gap-3 text-sm text-blue-500">
                <span class="flex h-2 w-2 relative">
                    <span class="absolute inline-flex h-2 w-2 rounded-full bg-green-500 opacity-75 animate-ping"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-green-500"></span>
                </span>
                <span class="font-medium">System Live</span>
                <span class="w-px h-4 bg-blue-200 dark:bg-blue-800"></span>
                <span class="text-blue-400">{{ now()->format('M d, Y H:i') }}</span>
            </div>
        </div>

        {{-- Stats Cards --}}
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="glass-card rounded-2xl p-5 stat-card">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-blue-700 shadow-lg shadow-blue-500/25">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-blue-700 dark:text-blue-300 bg-blue-50 dark:bg-blue-900/30 px-2.5 py-1 rounded-full">{{ $totalVoters }}</span>
                </div>
                <p class="text-3xl font-bold text-blue-900 dark:text-white">{{ $totalVoters }}</p>
                <p class="text-sm text-blue-500/70 mt-1">Total Registered Voters</p>
                <div class="mt-3 pt-3 border-t border-blue-100/50 dark:border-blue-900/20">
                    <flux:button :href="route('voters.index')" size="sm" variant="ghost" wire:navigate class="text-blue-600 dark:text-blue-400 text-xs group">
                        View all <span class="inline-block transition-transform group-hover:translate-x-0.5">&rarr;</span>
                    </flux:button>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-5 stat-card">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-700 shadow-lg shadow-emerald-500/25">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-emerald-700 dark:text-emerald-300 bg-emerald-50 dark:bg-emerald-900/30 px-2.5 py-1 rounded-full">{{ $totalCandidates }}</span>
                </div>
                <p class="text-3xl font-bold text-blue-900 dark:text-white">{{ $totalCandidates }}</p>
                <p class="text-sm text-blue-500/70 mt-1">Registered Candidates</p>
                <div class="mt-3 pt-3 border-t border-blue-100/50 dark:border-blue-900/20">
                    <flux:button :href="route('candidates.index')" size="sm" variant="ghost" wire:navigate class="text-blue-600 dark:text-blue-400 text-xs group">
                        View all <span class="inline-block transition-transform group-hover:translate-x-0.5">&rarr;</span>
                    </flux:button>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-5 stat-card">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-violet-700 shadow-lg shadow-violet-500/25">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <span class="text-xs font-medium text-violet-700 dark:text-violet-300 bg-violet-50 dark:bg-violet-900/30 px-2.5 py-1 rounded-full">{{ $totalElections }}</span>
                </div>
                <p class="text-3xl font-bold text-blue-900 dark:text-white">{{ $totalElections }}</p>
                <p class="text-sm text-blue-500/70 mt-1">Total Elections</p>
                <div class="mt-3 pt-3 border-t border-blue-100/50 dark:border-blue-900/20">
                    <flux:button :href="route('elections.index')" size="sm" variant="ghost" wire:navigate class="text-blue-600 dark:text-blue-400 text-xs group">
                        View all <span class="inline-block transition-transform group-hover:translate-x-0.5">&rarr;</span>
                    </flux:button>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-5 stat-card">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-amber-500 to-amber-700 shadow-lg shadow-amber-500/25">
                        <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    </div>
                    <span class="text-xs font-medium text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-900/30 px-2.5 py-1 rounded-full">{{ $turnout }}%</span>
                </div>
                <p class="text-3xl font-bold text-blue-900 dark:text-white">{{ $totalVotes }}</p>
                <p class="text-sm text-blue-500/70 mt-1">Total Votes Cast</p>
                <div class="mt-3 pt-3 border-t border-blue-100/50 dark:border-blue-900/20">
                    <flux:button :href="route('votes.index')" size="sm" variant="ghost" wire:navigate class="text-blue-600 dark:text-blue-400 text-xs group">
                        View all <span class="inline-block transition-transform group-hover:translate-x-0.5">&rarr;</span>
                    </flux:button>
                </div>
            </div>
        </div>

        {{-- Main Content: Charts + Results + Sidebar --}}
        <div class="grid gap-6 lg:grid-cols-3">

            {{-- Left Column (2/3) --}}
            <div class="lg:col-span-2 flex flex-col gap-6">

                {{-- Charts Row (side by side) --}}
                <div class="grid sm:grid-cols-2 gap-5">
                    <div class="glass-card rounded-2xl p-5">
                        <h3 class="text-sm font-semibold text-blue-900 dark:text-white mb-3">Votes Per Day</h3>
                        <canvas data-chart='{!! $chartLine !!}' height="180"></canvas>
                    </div>
                    <div class="glass-card rounded-2xl p-5">
                        <h3 class="text-sm font-semibold text-blue-900 dark:text-white mb-3">Votes by Election</h3>
                        <canvas data-chart='{!! $chartDoughnut !!}' height="180"></canvas>
                    </div>
                </div>

                {{-- Election Results --}}
                <div class="glass-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="text-base font-semibold text-blue-900 dark:text-white">Election Results</h3>
                            <p class="text-xs text-blue-500/70 mt-0.5">Live vote counts per candidate</p>
                        </div>
                        @if ($candidates->isNotEmpty())
                            <flux:button :href="route('votes.create')" variant="primary" size="sm" wire:navigate class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                                <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Cast Vote
                            </flux:button>
                        @endif
                    </div>

                    @if ($candidates->isEmpty())
                        <div class="flex flex-col items-center justify-center py-12">
                            <svg class="h-14 w-14 mb-3 text-blue-300 dark:text-blue-600/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <p class="font-medium text-blue-800 dark:text-blue-200">No candidates added yet</p>
                            <p class="text-xs mt-1 text-blue-500/70">Add candidates to see live results here.</p>
                            <flux:button :href="route('candidates.create')" size="sm" variant="primary" class="mt-4" wire:navigate>Add Candidate</flux:button>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($candidates->sortByDesc('votes_count') as $candidate)
                                @php
                                    $percentage = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 1) : 0;
                                    $rank = $loop->iteration;
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[11px] font-bold {{ $rank === 1 ? 'bg-blue-500 text-white shadow-sm shadow-blue-500/40' : 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400' }}">
                                                {{ $rank }}
                                            </span>
                                            <span class="text-sm font-medium text-blue-900 dark:text-white truncate">{{ $candidate->name }}</span>
                                            <span class="hidden sm:inline-flex text-[11px] text-blue-500 bg-blue-50 dark:bg-blue-900/30 px-2 py-0.5 rounded-full border border-blue-100/50 dark:border-blue-800/50 shrink-0">{{ $candidate->position }}</span>
                                        </div>
                                        <span class="text-sm font-semibold text-blue-900 dark:text-white shrink-0 ml-2">
                                            {{ $candidate->votes_count }}
                                            <span class="font-normal text-blue-400 text-xs">({{ $percentage }}%)</span>
                                        </span>
                                    </div>
                                    <div class="h-2 rounded-full bg-blue-50 dark:bg-blue-900/30 overflow-hidden">
                                        <div class="h-full rounded-full bg-gradient-to-r from-blue-500 to-blue-600 transition-all duration-700 ease-out shadow-sm" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-5 pt-4 border-t border-blue-100/50 dark:border-blue-900/30 flex items-center justify-between text-xs">
                            <span class="text-blue-500/70">Total votes: <strong class="text-blue-900 dark:text-white">{{ $totalVotes }}</strong></span>
                            <span class="text-blue-500/70">Turnout: <strong class="text-blue-900 dark:text-white">{{ $turnout }}%</strong></span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column (1/3) --}}
            <div class="flex flex-col gap-5">

                {{-- Quick Actions --}}
                <div class="glass-card rounded-2xl p-5">
                    <h3 class="text-sm font-semibold text-blue-900 dark:text-white mb-3">Quick Actions</h3>
                    <div class="grid gap-2.5">
                        <a href="{{ route('elections.create') }}" wire:navigate class="flex items-center gap-3 rounded-xl border border-blue-100/60 dark:border-blue-900/30 p-3 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:border-blue-300 dark:hover:border-blue-700 transition-all group">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-violet-500 to-violet-600 text-white shadow-sm group-hover:scale-110 transition-transform">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-blue-900 dark:text-white truncate">New Election</p>
                                <p class="text-[11px] text-blue-400">Set up an election cycle</p>
                            </div>
                            <svg class="h-3.5 w-3.5 text-blue-400 group-hover:translate-x-0.5 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('positions.create') }}" wire:navigate class="flex items-center gap-3 rounded-xl border border-blue-100/60 dark:border-blue-900/30 p-3 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:border-blue-300 dark:hover:border-blue-700 transition-all group">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-sm group-hover:scale-110 transition-transform">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-blue-900 dark:text-white truncate">Add Position</p>
                                <p class="text-[11px] text-blue-400">Create a new ballot position</p>
                            </div>
                            <svg class="h-3.5 w-3.5 text-blue-400 group-hover:translate-x-0.5 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('candidates.create') }}" wire:navigate class="flex items-center gap-3 rounded-xl border border-blue-100/60 dark:border-blue-900/30 p-3 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:border-blue-300 dark:hover:border-blue-700 transition-all group">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-sm group-hover:scale-110 transition-transform">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-blue-900 dark:text-white truncate">Add Candidate</p>
                                <p class="text-[11px] text-blue-400">Register a candidate to run</p>
                            </div>
                            <svg class="h-3.5 w-3.5 text-blue-400 group-hover:translate-x-0.5 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('voters.create') }}" wire:navigate class="flex items-center gap-3 rounded-xl border border-blue-100/60 dark:border-blue-900/30 p-3 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:border-blue-300 dark:hover:border-blue-700 transition-all group">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-amber-500 to-amber-600 text-white shadow-sm group-hover:scale-110 transition-transform">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 17.25v-1.5a3 3 0 013-3h6.75a3 3 0 013 3v1.5"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-blue-900 dark:text-white truncate">Register Voter</p>
                                <p class="text-[11px] text-blue-400">Add a voter to the roll</p>
                            </div>
                            <svg class="h-3.5 w-3.5 text-blue-400 group-hover:translate-x-0.5 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ route('votes.create') }}" wire:navigate class="flex items-center gap-3 rounded-xl border border-blue-100/60 dark:border-blue-900/30 p-3 hover:bg-blue-50 dark:hover:bg-blue-900/20 hover:border-blue-300 dark:hover:border-blue-700 transition-all group">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 text-white shadow-sm group-hover:scale-110 transition-transform">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-blue-900 dark:text-white truncate">Cast Vote</p>
                                <p class="text-[11px] text-blue-400">Record a ballot</p>
                            </div>
                            <svg class="h-3.5 w-3.5 text-blue-400 group-hover:translate-x-0.5 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Voter Turnout --}}
                <div class="glass-card rounded-2xl p-5">
                    <h3 class="text-sm font-semibold text-blue-900 dark:text-white mb-3">Voter Turnout</h3>
                    <div class="flex items-center justify-center">
                        <div class="relative h-32 w-32">
                            <svg class="h-32 w-32 -rotate-90" viewBox="0 0 120 120">
                                <circle cx="60" cy="60" r="50" fill="none" stroke="currentColor" stroke-width="8" class="text-blue-50 dark:text-blue-900/30" />
                                <circle cx="60" cy="60" r="50" fill="none" stroke="currentColor" stroke-width="8" stroke-dasharray="{{ 2 * pi() * 50 }}" stroke-dashoffset="{{ 2 * pi() * 50 * (1 - ($totalVoters > 0 ? $totalVotes / $totalVoters : 0)) }}" class="stroke-blue-500 transition-all duration-1000" stroke-linecap="round" />
                            </svg>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <p class="text-2xl font-bold text-blue-900 dark:text-white">{{ $turnout }}%</p>
                                    <p class="text-[10px] text-blue-500/70">Turnout</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 grid grid-cols-2 gap-2.5 text-center text-xs">
                        <div class="rounded-xl bg-blue-50 dark:bg-blue-900/30 p-2.5">
                            <p class="font-bold text-blue-900 dark:text-white text-base">{{ $totalVotes }}</p>
                            <p class="text-[10px] text-blue-500/70">Voted</p>
                        </div>
                        <div class="rounded-xl bg-blue-50 dark:bg-blue-900/30 p-2.5">
                            <p class="font-bold text-blue-900 dark:text-white text-base">{{ max(0, $totalVoters - $totalVotes) }}</p>
                            <p class="text-[10px] text-blue-500/70">Remaining</p>
                        </div>
                    </div>
                </div>

                {{-- Recent Elections --}}
                <div class="glass-card rounded-2xl p-5">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-semibold text-blue-900 dark:text-white">Recent Elections</h3>
                        <flux:button :href="route('elections.index')" size="sm" variant="ghost" wire:navigate class="text-blue-600 text-xs">View all</flux:button>
                    </div>
                    @if ($elections->isEmpty())
                        <p class="text-xs text-blue-400 text-center py-3">No elections yet</p>
                    @else
                        <div class="space-y-2">
                            @foreach ($elections as $election)
                                <a href="{{ route('elections.show', $election['id']) }}" wire:navigate class="flex items-center justify-between p-2.5 rounded-xl hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-colors group">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400">
                                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-medium text-blue-900 dark:text-white truncate">{{ $election['title'] }}</p>
                                            <p class="text-[11px] text-blue-400">{{ $election['candidates_count'] ?? 0 }} candidates</p>
                                        </div>
                                    </div>
                                    <span class="text-[11px] font-medium px-2 py-0.5 rounded-full {{ $election['status'] === 'active' ? 'bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400' : ($election['status'] === 'completed' ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400' : 'bg-gray-50 dark:bg-gray-900/30 text-gray-500') }}">
                                        {{ ucfirst($election['status']) }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-chart]').forEach((el) => {
                try {
                    const config = JSON.parse(el.dataset.chart);
                    if (config.type && config.data) {
                        new Chart(el, config);
                    }
                } catch (e) {
                    console.error('Chart error:', e);
                }
            });
        });
    </script>
    @endpush
</x-layouts::app>
