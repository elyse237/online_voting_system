<x-layouts::app :title="__('Edit Position')">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('positions.index')" wire:navigate>Positions</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('positions.show', $position)" wire:navigate>{{ $position->name }}</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Edit</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>

        <div class="glass-card rounded-2xl p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-blue-900 dark:text-white">Edit Position</h2>
                <p class="text-sm text-blue-500/70 mt-1">Update position details</p>
            </div>

            <form method="POST" action="{{ route('positions.update', $position) }}" class="flex flex-col gap-6">
                @csrf @method('PUT')

                <flux:select name="election_id" :label="__('Election')" required>
                    @foreach (\App\Models\Election::all() as $election)
                        <option value="{{ $election->id }}" @selected(old('election_id', $position->election_id) == $election->id)>{{ $election->title }}</option>
                    @endforeach
                </flux:select>

                <flux:input name="name" :label="__('Position Name')" :value="old('name', $position->name)" required />

                <div>
                    <flux:textarea name="description" :label="__('Description')" :value="old('description', $position->description)" rows="3" />
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <flux:input name="max_votes" :label="__('Max Votes Per Voter')" type="number" :value="old('max_votes', $position->max_votes)" required min="1" max="10" />
                    <flux:input name="order" :label="__('Display Order')" type="number" :value="old('order', $position->order)" required min="0" />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <flux:button variant="primary" type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                        {{ __('Update Position') }}
                    </flux:button>
                    <flux:button :href="route('positions.index')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
