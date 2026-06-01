<x-layouts::app :title="__('Voters')">
    <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between">
            <div>
                <flux:heading size="xl" class="text-blue-900 dark:text-white">Voters</flux:heading>
                <flux:text class="text-blue-500/70 mt-1">Registered voters in the election roll</flux:text>
            </div>
            <flux:button :href="route('voters.create')" variant="primary" wire:navigate class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                <svg class="mr-1.5 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Register Voter
            </flux:button>
        </div>

        <x-auth-session-status class="text-center" :status="session('status')" />

        <div class="glass-card rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-blue-100/50 dark:border-blue-900/30">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">National ID</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Election</th>
                            <th class="px-6 py-4 text-center text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-blue-500/70 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-blue-50 dark:divide-blue-900/20">
                        @forelse ($voters as $voter)
                            <tr class="hover:bg-blue-50/50 dark:hover:bg-blue-900/10 transition-colors">
                                <td class="px-6 py-4">
                                    <a href="{{ route('voters.show', $voter) }}" wire:navigate class="font-medium text-blue-900 dark:text-white hover:text-blue-600">{{ $voter->name }}</a>
                                </td>
                                <td class="px-6 py-4 text-blue-500/70 font-mono text-xs">{{ $voter->national_id }}</td>
                                <td class="px-6 py-4 text-sm text-blue-500/70">{{ $voter->election?->title ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if ($voter->has_voted || $voter->vote)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 dark:bg-green-900/30 px-2.5 py-0.5 text-xs font-medium text-green-600 dark:text-green-400 border border-green-200/50 dark:border-green-800/50">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            Voted
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 dark:bg-blue-900/30 px-2.5 py-0.5 text-xs font-medium text-blue-600 dark:text-blue-400 border border-blue-200/50 dark:border-blue-800/50">
                                            <span class="h-1.5 w-1.5 rounded-full bg-blue-400"></span>
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <flux:button :href="route('voters.show', $voter)" size="sm" variant="ghost" wire:navigate class="text-blue-600">View</flux:button>
                                        <flux:button :href="route('voters.edit', $voter)" size="sm" variant="ghost" wire:navigate class="text-blue-600">Edit</flux:button>
                                        <form method="POST" action="{{ route('voters.destroy', $voter) }}" onsubmit="return confirm('Are you sure?')" class="inline">
                                            @csrf @method('DELETE')
                                            <flux:button type="submit" size="sm" variant="danger" class="cursor-pointer">Delete</flux:button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center gap-3">
                                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 dark:bg-blue-900/30">
                                            <svg class="h-8 w-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857"/></svg>
                                        </div>
                                        <p class="font-medium text-blue-900 dark:text-white">No voters registered yet</p>
                                        <flux:button :href="route('voters.create')" size="sm" variant="primary" wire:navigate>Register your first voter</flux:button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-blue-100/50 dark:border-blue-900/30">
                {{ $voters->links() }}
            </div>
        </div>
    </div>
</x-layouts::app>
