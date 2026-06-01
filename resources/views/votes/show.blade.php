<x-layouts::app :title="__('Vote Details')">
    <div class="max-w-2xl mx-auto flex flex-col gap-6">
        <flux:breadcrumbs>
            <flux:breadcrumbs.item :href="route('votes.index')" wire:navigate>Votes</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Vote #{{ $vote->id }}</flux:breadcrumbs.item>
        </flux:breadcrumbs>

        <div class="glass-card rounded-2xl p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-blue-900 dark:text-white">Vote Record</h1>
                    <p class="text-sm text-blue-500/70 mt-1">Cast on {{ $vote->created_at->format('F d, Y \a\t H:i') }}</p>
                </div>
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-green-500 to-green-600 shadow-lg shadow-green-500/25">
                    <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div class="rounded-xl bg-blue-50/50 dark:bg-blue-900/10 p-5">
                    <p class="text-xs text-blue-500/70 uppercase tracking-wider font-semibold">Voter</p>
                    <p class="font-semibold text-blue-900 dark:text-white text-lg mt-1">{{ $vote->voter?->name ?? 'Deleted Voter' }}</p>
                    <p class="text-xs text-blue-400 mt-1">ID: {{ $vote->voter?->national_id ?? 'N/A' }}</p>
                </div>
                <div class="rounded-xl bg-blue-50/50 dark:bg-blue-900/10 p-5">
                    <p class="text-xs text-blue-500/70 uppercase tracking-wider font-semibold">Candidate</p>
                    <p class="font-semibold text-blue-900 dark:text-white text-lg mt-1">{{ $vote->candidate?->name ?? 'Deleted Candidate' }}</p>
                    <p class="text-xs text-blue-400 mt-1">{{ $vote->candidate?->position ?? 'N/A' }}</p>
                </div>
                <div class="rounded-xl bg-blue-50/50 dark:bg-blue-900/10 p-5">
                    <p class="text-xs text-blue-500/70 uppercase tracking-wider font-semibold">Election</p>
                    <p class="font-medium text-blue-900 dark:text-white mt-1">{{ $vote->election?->title ?? 'N/A' }}</p>
                </div>
                <div class="rounded-xl bg-blue-50/50 dark:bg-blue-900/10 p-5">
                    <p class="text-xs text-blue-500/70 uppercase tracking-wider font-semibold">Position</p>
                    <p class="font-medium text-blue-900 dark:text-white mt-1">{{ $vote->position?->name ?? $vote->candidate?->position ?? 'N/A' }}</p>
                </div>
            </div>

            @if ($vote->ip_address)
                <div class="mt-6 rounded-xl bg-gray-50/50 dark:bg-gray-900/10 p-4 text-xs text-blue-400">
                    <p>IP: {{ $vote->ip_address }} | User Agent: {{ Str::limit($vote->user_agent, 80) }}</p>
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
