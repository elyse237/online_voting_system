<x-layouts::app :title="__('Add Candidate')">
    <div class="max-w-lg mx-auto">
        <div class="mb-6">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('candidates.index')" wire:navigate>Candidates</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Add</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>

        <div class="glass-card rounded-2xl p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-blue-900 dark:text-white">Add Candidate</h2>
                <p class="text-sm text-blue-500/70 mt-1">Add a new candidate to the ballot</p>
            </div>

            <form method="POST" action="{{ route('candidates.store') }}" class="flex flex-col gap-6">
                @csrf

                <flux:input name="name" label="Full Name" :value="old('name')" type="text" required autofocus placeholder="Enter full name" />
                <flux:input name="position" label="Position" :value="old('position')" type="text" required placeholder="e.g. President, Secretary, Treasurer" />
                <flux:input name="party" label="Political Party" :value="old('party')" type="text" placeholder="e.g. Democratic Party" />
                <div>
                    <flux:textarea name="biography" label="Biography" :value="old('biography')" placeholder="Candidate background..." rows="3" />
                </div>

                <flux:select name="election_id" label="Election" :value="old('election_id')">
                    <option value="">Select election (optional)</option>
                    @foreach ($elections as $election)
                        <option value="{{ $election->id }}" @selected(old('election_id') == $election->id)>{{ $election->title }}</option>
                    @endforeach
                </flux:select>

                <flux:select name="position_id" label="Position (linked)" :value="old('position_id', request('position_id'))">
                    <option value="">Select position (optional)</option>
                    @foreach ($positions as $position)
                        <option value="{{ $position->id }}" @selected(old('position_id', request('position_id')) == $position->id)>{{ $position->name }} ({{ $position->election?->title ?? 'No election' }})</option>
                    @endforeach
                </flux:select>

                <div class="flex items-center justify-between gap-4 pt-2">
                    <flux:button :href="route('candidates.index')" variant="ghost" wire:navigate>Cancel</flux:button>
                    <flux:button variant="primary" type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">Add Candidate</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
