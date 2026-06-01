<x-layouts::app :title="__('Positions')">
    <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl" class="text-blue-900 dark:text-white">Positions</flux:heading>
                <flux:text class="text-blue-500/70 mt-1">Manage election positions and roles</flux:text>
            </div>
            <flux:button :href="route('positions.create')" variant="primary" wire:navigate class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                Create Position
            </flux:button>
        </div>

        @if (session('status'))
            <div class="rounded-xl bg-green-50 dark:bg-green-900/30 border border-green-100 dark:border-green-800/50 p-4 text-sm text-green-700 dark:text-green-400">
                {{ session('status') }}
            </div>
        @endif

        @if ($positions->isEmpty())
            <div class="glass-card rounded-2xl p-12 text-center">
                <div class="flex justify-center mb-4">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 dark:bg-blue-900/30">
                        <svg class="h-8 w-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                </div>
                <p class="font-medium text-blue-900 dark:text-white">No positions yet</p>
                <p class="text-sm text-blue-500/70 mt-1">Create positions for your elections.</p>
                <flux:button :href="route('positions.create')" variant="primary" class="mt-4" wire:navigate>Create Position</flux:button>
            </div>
        @else
            <div class="glass-card rounded-2xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-blue-100/50 dark:border-blue-900/30">
                                <th class="text-left py-4 px-6 text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Name</th>
                                <th class="text-left py-4 px-6 text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Election</th>
                                <th class="text-center py-4 px-6 text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Candidates</th>
                                <th class="text-center py-4 px-6 text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Max Votes</th>
                                <th class="text-center py-4 px-6 text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Order</th>
                                <th class="text-right py-4 px-6 text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-blue-50 dark:divide-blue-900/20">
                            @foreach ($positions as $position)
                                <tr class="hover:bg-blue-50/50 dark:hover:bg-blue-900/10 transition-colors">
                                    <td class="py-4 px-6">
                                        <a href="{{ route('positions.show', $position) }}" wire:navigate class="font-medium text-blue-900 dark:text-white hover:text-blue-600">{{ $position->name }}</a>
                                        @if ($position->description)
                                            <p class="text-xs text-blue-400 mt-0.5 line-clamp-1">{{ $position->description }}</p>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-sm text-blue-700 dark:text-blue-300">{{ $position->election?->title ?? 'N/A' }}</td>
                                    <td class="py-4 px-6 text-center text-sm text-blue-700 dark:text-blue-300">{{ $position->candidates_count }}</td>
                                    <td class="py-4 px-6 text-center text-sm text-blue-700 dark:text-blue-300">{{ $position->max_votes }}</td>
                                    <td class="py-4 px-6 text-center text-sm text-blue-700 dark:text-blue-300">{{ $position->order }}</td>
                                    <td class="py-4 px-6 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <flux:button :href="route('positions.show', $position)" size="sm" variant="ghost" wire:navigate class="text-blue-600">View</flux:button>
                                            <flux:button :href="route('positions.edit', $position)" size="sm" variant="ghost" wire:navigate class="text-blue-600">Edit</flux:button>
                                            <form method="POST" action="{{ route('positions.destroy', $position) }}" class="inline" onsubmit="return confirm('Delete this position?')">
                                                @csrf @method('DELETE')
                                                <flux:button size="sm" variant="danger" type="submit">Delete</flux:button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-blue-100/50 dark:border-blue-900/30">
                    {{ $positions->links() }}
                </div>
            </div>
        @endif
    </div>
</x-layouts::app>
