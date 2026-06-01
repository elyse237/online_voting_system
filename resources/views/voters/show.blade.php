<x-layouts::app :title="__($voter->name)">
    <div class="max-w-2xl mx-auto flex flex-col gap-6">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item :href="route('voters.index')" wire:navigate>Voters</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>{{ $voter->name }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>

        <div class="glass-card rounded-2xl p-8">
            <div class="flex items-start justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 text-white text-xl font-bold shadow-lg shadow-blue-500/25">
                        {{ implode('', array_map(fn($w) => $w[0], explode(' ', $voter->name))) }}
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-blue-900 dark:text-white">{{ $voter->name }}</h1>
                        <p class="text-sm text-blue-500/70 mt-1">ID: {{ $voter->national_id }}</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <flux:button :href="route('voters.edit', $voter)" variant="primary" wire:navigate class="bg-gradient-to-r from-blue-600 to-blue-700">Edit</flux:button>
                </div>
            </div>
        </div>

        <div class="glass-card rounded-2xl p-6">
            <h3 class="text-lg font-semibold text-blue-900 dark:text-white mb-4">Voter Details</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="rounded-xl bg-blue-50/50 dark:bg-blue-900/10 p-4">
                    <p class="text-xs text-blue-500/70 uppercase tracking-wider">Email</p>
                    <p class="font-medium text-blue-900 dark:text-white mt-1">{{ $voter->email ?? 'N/A' }}</p>
                </div>
                <div class="rounded-xl bg-blue-50/50 dark:bg-blue-900/10 p-4">
                    <p class="text-xs text-blue-500/70 uppercase tracking-wider">Phone</p>
                    <p class="font-medium text-blue-900 dark:text-white mt-1">{{ $voter->phone ?? 'N/A' }}</p>
                </div>
                <div class="rounded-xl bg-blue-50/50 dark:bg-blue-900/10 p-4">
                    <p class="text-xs text-blue-500/70 uppercase tracking-wider">Election</p>
                    <p class="font-medium text-blue-900 dark:text-white mt-1">{{ $voter->election?->title ?? 'N/A' }}</p>
                </div>
                <div class="rounded-xl bg-blue-50/50 dark:bg-blue-900/10 p-4">
                    <p class="text-xs text-blue-500/70 uppercase tracking-wider">Status</p>
                    <p class="mt-1">
                        @if ($voter->has_voted || $voter->vote)
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-green-600 dark:text-green-400 bg-green-50 dark:bg-green-900/30 px-2.5 py-1 rounded-full">
                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                Voted
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 px-2.5 py-1 rounded-full">
                                <span class="h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                                Not Voted
                            </span>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        @if ($voter->vote)
            <div class="glass-card rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-blue-900 dark:text-white mb-4">Vote Record</h3>
                <div class="rounded-xl bg-blue-50/50 dark:bg-blue-900/10 p-4 flex items-center justify-between">
                    <div>
                        <p class="text-xs text-blue-500/70 uppercase tracking-wider">Voted For</p>
                        <p class="font-medium text-blue-900 dark:text-white mt-1">{{ $voter->vote->candidate?->name ?? 'N/A' }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-blue-500/70 uppercase tracking-wider">Date</p>
                        <p class="font-medium text-blue-900 dark:text-white mt-1">{{ $voter->vote->created_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-layouts::app>
