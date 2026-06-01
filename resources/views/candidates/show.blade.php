<x-layouts::app :title="__($candidate->name)">
    <div class="max-w-2xl mx-auto flex flex-col gap-6">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item :href="route('candidates.index')" wire:navigate>Candidates</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>{{ $candidate->name }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>

        <div class="glass-card rounded-2xl p-8">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 text-white text-xl font-bold shadow-lg shadow-blue-500/25">
                        {{ implode('', array_map(fn($w) => $w[0], explode(' ', $candidate->name))) }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-blue-900 dark:text-white">{{ $candidate->name }}</h1>
                        <span class="inline-flex rounded-full bg-blue-50 dark:bg-blue-900/30 px-3 py-1 text-xs font-medium text-blue-600 dark:text-blue-400 border border-blue-100/50 dark:border-blue-800/50 mt-2">
                            {{ $candidate->position }}
                        </span>
                        @if ($candidate->party)
                            <span class="inline-flex rounded-full bg-blue-50 dark:bg-blue-900/30 px-3 py-1 text-xs font-medium text-blue-600 dark:text-blue-400 border border-blue-100/50 dark:border-blue-800/50 mt-2 ml-2">
                                {{ $candidate->party }}
                            </span>
                        @endif
                    </div>
                </div>
                <flux:button :href="route('candidates.edit', $candidate)" variant="primary" wire:navigate class="bg-gradient-to-r from-blue-600 to-blue-700">Edit</flux:button>
            </div>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            <div class="glass-card rounded-xl p-5 text-center">
                <p class="text-2xl font-bold text-blue-900 dark:text-white">{{ $candidate->votes_count }}</p>
                <p class="text-xs text-blue-500/70">Total Votes</p>
            </div>
            <div class="glass-card rounded-xl p-5 text-center">
                <p class="text-2xl font-bold text-blue-900 dark:text-white">{{ $candidate->election?->title ?? 'N/A' }}</p>
                <p class="text-xs text-blue-500/70">Election</p>
            </div>
            <div class="glass-card rounded-xl p-5 text-center">
                <p class="text-2xl font-bold text-blue-900 dark:text-white">{{ $candidate->votes_count > 0 ? $candidate->votes->count() : 0 }}</p>
                <p class="text-xs text-blue-500/70">Voters</p>
            </div>
        </div>

        @if ($candidate->biography)
            <div class="glass-card rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-white mb-3">Biography</h3>
                <p class="text-sm text-blue-500/70 leading-relaxed">{{ $candidate->biography }}</p>
            </div>
        @endif
    </div>
</x-layouts::app>
