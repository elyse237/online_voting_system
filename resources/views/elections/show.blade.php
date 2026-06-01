<x-layouts::app :title="__($election->title)">
    <div class="flex flex-col gap-6">
        {{-- Breadcrumbs --}}
        <flux:breadcrumbs>
            <flux:breadcrumbs.item :href="route('elections.index')" wire:navigate>Elections</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>{{ $election->title }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>

        {{-- Header --}}
        <div class="glass-card rounded-2xl p-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <h1 class="text-2xl font-bold text-blue-900 dark:text-white">{{ $election->title }}</h1>
                        <span class="inline-flex items-center gap-1 text-xs font-medium px-2.5 py-1 rounded-full {{ $election->status === 'active' ? 'bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400 border border-green-200/50' : ($election->status === 'completed' ? 'bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 border border-blue-200/50' : 'bg-gray-50 dark:bg-gray-900/30 text-gray-500 border border-gray-200/50') }}">
                            @if ($election->status === 'active')
                                <span class="flex h-1.5 w-1.5 rounded-full bg-green-500"></span>
                            @endif
                            {{ ucfirst($election->status) }}
                        </span>
                    </div>
                    @if ($election->description)
                        <p class="text-blue-500/70">{{ $election->description }}</p>
                    @endif
                    <div class="flex items-center gap-4 mt-3 text-sm text-blue-500/70">
                        <span>Start: {{ $election->start_date->format('M d, Y H:i') }}</span>
                        <span>End: {{ $election->end_date->format('M d, Y H:i') }}</span>
                    </div>
                </div>
                <div class="flex gap-2">
                    <flux:button :href="route('elections.edit', $election)" variant="primary" wire:navigate class="bg-gradient-to-r from-blue-600 to-blue-700">Edit</flux:button>
                    <flux:button :href="route('positions.create', ['election_id' => $election->id])" variant="primary" wire:navigate>Add Position</flux:button>
                </div>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div class="grid sm:grid-cols-3 gap-4">
            <div class="glass-card rounded-xl p-5 text-center">
                <p class="text-2xl font-bold text-blue-900 dark:text-white">{{ $election->candidates->count() }}</p>
                <p class="text-xs text-blue-500/70">Candidates</p>
            </div>
            <div class="glass-card rounded-xl p-5 text-center">
                <p class="text-2xl font-bold text-blue-900 dark:text-white">{{ $election->voters->count() }}</p>
                <p class="text-xs text-blue-500/70">Registered Voters</p>
            </div>
            <div class="glass-card rounded-xl p-5 text-center">
                <p class="text-2xl font-bold text-blue-900 dark:text-white">{{ $election->positions->count() }}</p>
                <p class="text-xs text-blue-500/70">Positions</p>
            </div>
        </div>

        {{-- Positions & Candidates --}}
        @foreach ($election->positions as $position)
            <div class="glass-card rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-white mb-4">{{ $position->name }}</h3>
                @php $posCandidates = $election->candidates->where('position_id', $position->id); @endphp
                @if ($posCandidates->isEmpty())
                    <p class="text-sm text-blue-400 text-center py-4">No candidates for this position</p>
                @else
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($posCandidates as $candidate)
                            <div class="rounded-xl border border-blue-100/60 dark:border-blue-900/30 p-4 hover:bg-blue-50/50 dark:hover:bg-blue-900/10 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white text-sm font-bold shadow-md">
                                        {{ implode('', array_map(fn($w) => $w[0], explode(' ', $candidate->name))) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-blue-900 dark:text-white text-sm">{{ $candidate->name }}</p>
                                        @if ($candidate->party)
                                            <p class="text-xs text-blue-400">{{ $candidate->party }}</p>
                                        @endif
                                    </div>
                                </div>
                                @if ($candidate->votes_count > 0)
                                    <div class="mt-3 flex items-center justify-between text-xs">
                                        <span class="text-blue-500/70">Votes: {{ $candidate->votes_count }}</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach

        {{-- Candidates without a position --}}
        @php $noPosCandidates = $election->candidates->whereNull('position_id'); @endphp
        @if ($noPosCandidates->isNotEmpty())
            <div class="glass-card rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-white mb-4">Other Candidates</h3>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($noPosCandidates as $candidate)
                        <div class="rounded-xl border border-blue-100/60 dark:border-blue-900/30 p-4">
                            <p class="font-medium text-blue-900 dark:text-white">{{ $candidate->name }}</p>
                            <p class="text-xs text-blue-400">{{ $candidate->position }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-layouts::app>
