<x-layouts::auth :title="__('Forgot password')">
    <div class="flex flex-col gap-6">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-blue-900 dark:text-white">Reset Password</h1>
            <p class="text-sm text-blue-500/70 mt-1">Enter your email and we'll send you a reset link</p>
        </div>

        <div class="text-sm text-blue-500/70 text-center">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </div>

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-6">
            @csrf

            <flux:input
                name="email"
                :label="__('Email address')"
                :value="old('email')"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@example.com"
            />

            <flux:button variant="primary" type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 shadow-lg shadow-blue-500/25">
                {{ __('Email Password Reset Link') }}
            </flux:button>
        </form>

        <div class="text-center text-sm text-blue-500/70">
            <flux:link :href="route('login')" wire:navigate class="text-blue-600 dark:text-blue-400 font-semibold">{{ __('Back to login') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
