<x-layouts::app :title="__('Candidates')">
    <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl" class="text-blue-900 dark:text-white">Candidates</flux:heading>
                <flux:text class="text-blue-500/70 mt-1">Candidates running for various positions</flux:text>
            </div>
            <flux:button :href="route('candidates.create')" variant="primary" wire:navigate class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add Candidate
            </flux:button>
        </div>

        <x-auth-session-status class="text-center" :status="session('status')" />

        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-blue-100/50 dark:border-blue-900/30">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Position</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Party</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Election</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Votes</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-blue-50 dark:divide-blue-900/20">
                        @forelse ($candidates as $candidate)
                            <tr class="hover:bg-blue-50/50 dark:hover:bg-blue-900/10 transition-colors">
                                <td class="px-6 py-4">
                                    <a href="{{ route('candidates.show', $candidate) }}" wire:navigate class="font-medium text-blue-900 dark:text-white hover:text-blue-600">{{ $candidate->name }}</a>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full bg-blue-50 dark:bg-blue-900/30 px-2.5 py-0.5 text-xs font-medium text-blue-600 dark:text-blue-400 border border-blue-100/50 dark:border-blue-800/50">
                                        {{ $candidate->position }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-blue-500/70">{{ $candidate->party ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-blue-500/70">{{ $candidate->election?->title ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <div class="h-2 w-16 rounded-full bg-blue-50 dark:bg-blue-900/30 overflow-hidden">
                                            @php $max = $candidates->max('votes_count'); @endphp
                                            <div class="h-full rounded-full bg-gradient-to-r from-blue-500 to-blue-600" style="width: {{ $max > 0 ? ($candidate->votes_count / $max) * 100 : 0 }}%"></div>
                                        </div>
                                        <span class="text-sm font-medium text-blue-700 dark:text-blue-300">{{ $candidate->votes_count }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <flux:button :href="route('candidates.show', $candidate)" size="sm" variant="ghost" wire:navigate class="text-blue-600">View</flux:button>
                                        <flux:button :href="route('candidates.edit', $candidate)" size="sm" variant="ghost" wire:navigate class="text-blue-600">Edit</flux:button>
                                        <form method="POST" action="{{ route('candidates.destroy', $candidate) }}" onsubmit="return confirm('Are you sure?')" class="inline">
                                            @csrf @method('DELETE')
                                            <flux:button type="submit" size="sm" variant="danger" class="cursor-pointer">Delete</flux:button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 dark:bg-blue-900/30">
                                            <svg class="h-8 w-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        </div>
                                        <p class="font-medium text-blue-900 dark:text-white">No candidates added yet</p>
                                        <flux:button :href="route('candidates.create')" size="sm" variant="primary" wire:navigate>Add your first candidate</flux:button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-blue-100/50 dark:border-blue-900/30">
                {{ $candidates->links() }}
            </div>
        </div>
    </div>
</x-layouts::app>
