<x-layouts::app :title="__('Create Election')">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('elections.index')" wire:navigate>Elections</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Create</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>

        <div class="glass-card rounded-2xl p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-blue-900 dark:text-white">New Election</h2>
                <p class="text-sm text-blue-500/70 mt-1">Set up a new election cycle</p>
            </div>

            <form method="POST" action="{{ route('elections.store') }}" class="flex flex-col gap-6">
                @csrf

                <flux:input name="title" :label="__('Election Title')" :value="old('title')" required placeholder="e.g., 2026 General Election" />

                <div>
                    <flux:textarea name="description" :label="__('Description')" :value="old('description')" placeholder="Election details..." rows="3" />
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <flux:input name="start_date" :label="__('Start Date')" type="datetime-local" :value="old('start_date')" required />
                    <flux:input name="end_date" :label="__('End Date')" type="datetime-local" :value="old('end_date')" required />
                </div>

                <flux:select name="status" :label="__('Status')" :value="old('status', 'draft')" required>
                    <option value="draft">Draft</option>
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                </flux:select>

                <div class="flex items-center gap-3 pt-2">
                    <flux:button variant="primary" type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                        {{ __('Create Election') }}
                    </flux:button>
                    <flux:button :href="route('elections.index')" variant="ghost" wire:navigate>{{ __('Cancel') }}</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
