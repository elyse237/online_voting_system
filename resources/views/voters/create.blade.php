<x-layouts::app :title="__('Register Voter')">
    <div class="max-w-lg mx-auto">
        <div class="mb-6">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('voters.index')" wire:navigate>Voters</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>Register</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>

        <div class="glass-card rounded-2xl p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-blue-900 dark:text-white">Register Voter</h2>
                <p class="text-sm text-blue-500/70 mt-1">Add a new voter to the election roll</p>
            </div>

            <form method="POST" action="{{ route('voters.store') }}" class="flex flex-col gap-6">
                @csrf

                <flux:input name="name" label="Full Name" :value="old('name')" type="text" required autofocus placeholder="Enter full name" />
                <flux:input name="national_id" label="National ID" :value="old('national_id')" type="text" required placeholder="e.g. 1199881234567890" />
                <flux:input name="email" label="Email" :value="old('email')" type="email" placeholder="voter@example.com" />
                <flux:input name="phone" label="Phone" :value="old('phone')" type="text" placeholder="+250 7XX XXX XXX" />

                <flux:select name="election_id" label="Election" :value="old('election_id')">
                    <option value="">Select election (optional)</option>
                    @foreach ($elections as $election)
                        <option value="{{ $election->id }}">{{ $election->title }}</option>
                    @endforeach
                </flux:select>

                <div class="flex items-center justify-between gap-4 pt-2">
                    <flux:button :href="route('voters.index')" variant="ghost" wire:navigate>Cancel</flux:button>
                    <flux:button variant="primary" type="submit" class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">Register Voter</flux:button>
                </div>
            </form>
        </div>
    </div>
</x-layouts::app>
