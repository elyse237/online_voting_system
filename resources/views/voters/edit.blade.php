<x-layouts::app :title="__('Edit Voter')">
    <div class="max-w-lg mx-auto">
        <div class="mb-6">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('voters.index')" wire:navigate>Voters</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('voters.show', $voter)" wire:navigate>{{ $voter->name }}</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Edit</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>

        <div class="glass-card rounded-2xl p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-blue-900 dark:text-white">Edit Voter</h2>
                <p class="text-sm text-blue-500/70 mt-1">Update voter information</p>
            </div>

            <form method="POST" action="{{ route('voters.update', $voter) }}" class="flex flex-col gap-6">
                @csrf @method('PUT')

                <flux:input name="name" label="Full Name" :value="old('name', $voter->name)" type="text" required />
                <flux:input name="national_id" label="National ID" :value="old('national_id', $voter->national_id)" type="text" required />
                <flux:input name="email" label="Email" :value="old('email', $voter->email)" type="email" />
                <flux:input name="phone" label="Phone" :value="old('phone', $voter->phone)" type="text" />

                <flux:select name="election_id" label="Election" :value="old('election_id', $voter->election_id)">
                    <option value="">Select election (optional)</option>
                    @foreach ($elections as $election)
                        <option value="{{ $election->id }}" @selected($voter->election_id == $election->id)>{{ $election->title }}</option>
                    @endforeach
                </flux:select>

                <div class="flex items-center justify-between gap-4 pt-2">
                    <flux:button :href="route('voters.index')" variant="ghost" wire:navigate>Cancel</flux:button>
                    <flux:button variant="primary" type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">Update Voter</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
