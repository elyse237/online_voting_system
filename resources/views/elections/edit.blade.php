<x-layouts::app :title="__('Edit Election')">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('elections.index')" wire:navigate>Elections</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('elections.show', $election)" wire:navigate>{{ $election->title }}</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Edit</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>

        <div class="glass-card rounded-2xl p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-blue-900 dark:text-white">Edit Election</h2>
                <p class="text-sm text-blue-500/70 mt-1">Update election details</p>
            </div>

            <form method="POST" action="{{ route('elections.update', $election) }}" class="flex flex-col gap-6">
                @csrf @method('PUT')

                <flux:input name="title" :label="__('Election Title')" :value="old('title', $election->title)" required />

                <div>
                    <flux:textarea name="description" :label="__('Description')" :value="old('description', $election->description)" rows="3" />
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <flux:input name="start_date" :label="__('Start Date')" type="datetime-local" :value="old('start_date', $election->start_date->format('Y-m-d\TH:i'))" required />
                    <flux:input name="end_date" :label="__('End Date')" type="datetime-local" :value="old('end_date', $election->end_date->format('Y-m-d\TH:i'))" required />
                </div>

                <flux:select name="status" :label="__('Status')" :value="old('status', $election->status)" required>
                    <option value="draft" @selected($election->status === 'draft')>Draft</option>
                    <option value="active" @selected($election->status === 'active')>Active</option>
                    <option value="completed" @selected($election->status === 'completed')>Completed</option>
                </flux:select>

                <div class="flex items-center gap-3 pt-2">
                    <flux:button variant="primary" type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                        {{ __('Update Election') }}
                    </flux:button>
                    <flux:button :href="route('elections.index')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
