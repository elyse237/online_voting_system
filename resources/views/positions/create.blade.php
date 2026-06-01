<x-layouts::app :title="__('Create Position')">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('positions.index')" wire:navigate>Positions</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Create</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>

        <div class="glass-card rounded-2xl p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-blue-900 dark:text-white">New Position</h2>
                <p class="text-sm text-blue-500/70 mt-1">Add a position/role to an election</p>
            </div>

            <form method="POST" action="{{ route('positions.store') }}" class="flex flex-col gap-6">
                @csrf

                <flux:select name="election_id" :label="__('Election')" :value="old('election_id', request('election_id'))" required>
                    @foreach (\App\Models\Election::all() as $election)
                        <option value="{{ $election->id }}" @selected(old('election_id', request('election_id')) == $election->id)>{{ $election->title }}</option>
                    @endforeach
                </flux:select>

                <flux:input name="name" :label="__('Position Name')" :value="old('name')" required placeholder="e.g., President, Secretary" />

                <div>
                    <flux:textarea name="description" :label="__('Description')" :value="old('description')" placeholder="Role description..." rows="3" />
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <flux:input name="max_votes" :label="__('Max Votes Per Voter')" type="number" :value="old('max_votes', 1)" required min="1" max="10" />
                    <flux:input name="order" :label="__('Display Order')" type="number" :value="old('order', 0)" required min="0" />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <flux:button variant="primary" type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                        {{ __('Create Position') }}
                    </flux:button>
                    <flux:button :href="route('positions.index')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
