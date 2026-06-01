<x-layouts::app :title="__('Cast Vote')">
    <div class="max-w-lg mx-auto">
        <div class="mb-6">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('votes.index')" wire:navigate>Votes</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Cast Vote</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>

        <div class="glass-card rounded-2xl p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-blue-900 dark:text-white">Cast Vote</h2>
                <p class="text-sm text-blue-500/70 mt-1">Record a vote for a candidate</p>
            </div>

            <form method="POST" action="{{ route('votes.store') }}" class="flex flex-col gap-6">
                @csrf

                <flux:select name="voter_id" label="Select Voter" required>
                    <option value="">-- Choose a voter --</option>
                    @foreach ($voters as $voter)
                        <option value="{{ $voter->id }}" @selected(old('voter_id') == $voter->id)>
                            {{ $voter->name }} ({{ $voter->national_id }})
                        </option>
                    @endforeach
                </flux:select>

                <flux:select name="candidate_id" label="Select Candidate" required>
                    <option value="">-- Choose a candidate --</option>
                    @foreach ($candidates as $candidate)
                        <option value="{{ $candidate->id }}" @selected(old('candidate_id') == $candidate->id)>
                            {{ $candidate->name }} &mdash; {{ $candidate->position }}
                        </option>
                    @endforeach
                </flux:select>

                <flux:select name="election_id" label="Election">
                    <option value="">Select election (optional)</option>
                    @foreach ($elections as $election)
                        <option value="{{ $election->id }}" @selected(old('election_id') == $election->id)>{{ $election->title }}</option>
                    @endforeach
                </flux:select>

                <div class="rounded-xl bg-amber-50/80 dark:bg-amber-950/30 border border-amber-200/60 dark:border-amber-900/50 p-4 text-sm text-amber-800 dark:text-amber-300">
                    <div class="flex items-start gap-3">
                        <svg class="h-5 w-5 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Each voter can only vote once. This action cannot be undone.</span>
                    </div>
                </div>

                <div class="flex items-center justify-between gap-4 pt-2">
                    <flux:button :href="route('votes.index')" variant="ghost" wire:navigate>Cancel</flux:button>
                    <flux:button variant="primary" type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">Cast Vote</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
