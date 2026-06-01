<x-layouts::app :title="__('Votes')">
    <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl" class="text-blue-900 dark:text-white">Votes</flux:heading>
                <flux:text class="text-blue-500/70 mt-1">Record of all votes cast in the election</flux:text>
            </div>
            <flux:button :href="route('votes.create')" variant="primary" wire:navigate class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Cast Vote
            </flux:button>
        </div>

        <x-auth-session-status class="text-center" :status="session('status')" />

        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-blue-100/50 dark:border-blue-900/30">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Voter</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Candidate</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Position</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Election</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Date Cast</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-blue-50 dark:divide-blue-900/20">
                        @forelse ($votes as $vote)
                            <tr class="hover:bg-blue-50/50 dark:hover:bg-blue-900/10 transition-colors">
                                <td class="px-6 py-4 font-medium text-blue-900 dark:text-white">{{ $vote->voter?->name ?? 'Deleted' }}</td>
                                <td class="px-6 py-4 text-blue-900 dark:text-white">{{ $vote->candidate?->name ?? 'Deleted' }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex rounded-full bg-blue-50 dark:bg-blue-900/30 px-2.5 py-0.5 text-xs font-medium text-blue-600 dark:text-blue-400 border border-blue-100/50 dark:border-blue-800/50">
                                        {{ $vote->candidate?->position ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-blue-500/70">{{ $vote->election?->title ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-blue-500/70 text-xs">{{ $vote->created_at->format('M d, Y H:i') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <flux:button :href="route('votes.show', $vote)" size="sm" variant="ghost" wire:navigate class="text-blue-600">View</flux:button>
                                        <form method="POST" action="{{ route('votes.destroy', $vote) }}" onsubmit="return confirm('Remove this vote?')" class="inline">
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
                                            <svg class="h-8 w-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        </div>
                                        <p class="font-medium text-blue-900 dark:text-white">No votes cast yet</p>
                                        <flux:button :href="route('votes.create')" size="sm" variant="primary" wire:navigate>Cast your first vote</flux:button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-blue-100/50 dark:border-blue-900/30">
                {{ $votes->links() }}
            </div>
        </div>
    </div>
</x-layouts::app>
