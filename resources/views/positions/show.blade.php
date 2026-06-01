<x-layouts::app :title="__($position->name)">
    <div class="flex flex-col gap-6">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item :href="route('positions.index')" wire:navigate>Positions</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>{{ $position->name }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>

        <div class="glass-card rounded-2xl p-8">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-blue-900 dark:text-white">{{ $position->name }}</h1>
                    @if ($position->description)
                        <p class="text-blue-500/70 mt-1">{{ $position->description }}</p>
                    @endif
                    <div class="flex items-center gap-4 mt-3 text-sm text-blue-500/70">
                        <span>Election: <strong class="text-blue-700 dark:text-blue-300">{{ $position->election?->title ?? 'N/A' }}</strong></span>
                        <span>Max votes per voter: <strong class="text-blue-700 dark:text-blue-300">{{ $position->max_votes }}</strong></span>
                    </div>
                </div>
                <flux:button :href="route('positions.edit', $position)" variant="primary" wire:navigate class="bg-gradient-to-r from-blue-600 to-blue-700">Edit</flux:button>
            </div>
        </div>

        <div class="glass-card rounded-2xl p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-white">Candidates ({{ $position->candidates->count() }})</h3>
                <flux:button :href="route('candidates.create', ['position_id' => $position->id])" variant="primary" size="sm" wire:navigate>Add Candidate</flux:button>
            </div>

            @if ($position->candidates->isEmpty())
                <p class="text-sm text-blue-400 text-center py-8">No candidates for this position</p>
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($position->candidates as $candidate)
                        <a href="{{ route('candidates.show', $candidate) }}" wire:navigate class="rounded-xl border border-blue-100/60 dark:border-blue-900/30 p-5 hover:bg-blue-50/50 dark:hover:bg-blue-900/10 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-blue-500 to-blue-600 text-white font-bold shadow-md group-hover:scale-110 transition-transform">
                                    {{ implode('', array_map(fn($w) => $w[0], explode(' ', $candidate->name))) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-blue-900 dark:text-white">{{ $candidate->name }}</p>
                                    @if ($candidate->party)
                                        <p class="text-xs text-blue-400">{{ $candidate->party }}</p>
                                    @endif
                                    <p class="text-xs text-blue-500/70 mt-1">{{ $candidate->votes_count }} vote(s)</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
