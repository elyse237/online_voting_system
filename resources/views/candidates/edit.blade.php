<x-layouts::app :title="__('Edit Candidate')">
    <div class="max-w-lg mx-auto">
        <div class="mb-6">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('candidates.index')" wire:navigate>Candidates</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('candidates.show', $candidate)" wire:navigate>{{ $candidate->name }}</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Edit</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>

        <div class="glass-card rounded-2xl p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-blue-900 dark:text-white">Edit Candidate</h2>
                <p class="text-sm text-blue-500/70 mt-1">Update candidate details</p>
            </div>

            <form method="POST" action="{{ route('candidates.update', $candidate) }}" class="flex flex-col gap-6">
                @csrf @method('PUT')

                <flux:input name="name" label="Full Name" :value="old('name', $candidate->name)" required />
                <flux:input name="position" label="Position" :value="old('position', $candidate->position)" required />
                <flux:input name="party" label="Political Party" :value="old('party', $candidate->party)" />
                <div>
                    <flux:textarea name="biography" label="Biography" :value="old('biography', $candidate->biography)" rows="3" />
                </div>

                <flux:select name="election_id" label="Election" :value="old('election_id', $candidate->election_id)">
                    <option value="">Select election</option>
                    @foreach ($elections as $election)
                        <option value="{{ $election->id }}" @selected($candidate->election_id == $election->id)>{{ $election->title }}</option>
                    @endforeach
                </flux:select>

                <flux:select name="position_id" label="Position (linked)" :value="old('position_id', $candidate->position_id)">
                    <option value="">Select position</option>
                    @foreach ($positions as $position)
                        <option value="{{ $position->id }}" @selected($candidate->position_id == $position->id)>{{ $position->name }}</option>
                    @endforeach
                </flux:select>

                <div class="flex items-center justify-between gap-4 pt-2">
                    <flux:button :href="route('candidates.index')" variant="ghost" wire:navigate>Cancel</flux:button>
                    <flux:button variant="primary" type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">Update Candidate</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
