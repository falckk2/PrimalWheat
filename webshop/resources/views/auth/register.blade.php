<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Account type -->
        <div class="mt-4" x-data="{ type: '{{ old('account_type', 'consumer') }}' }">
            <x-input-label :value="__('Account type')" />
            <div class="mt-2 space-y-2">
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="radio" name="account_type" value="consumer" x-model="type" class="text-amber-700 focus:ring-amber-500">
                    {{ __('Consumer — buy grains and tools') }}
                </label>
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="radio" name="account_type" value="farmer" x-model="type" class="text-amber-700 focus:ring-amber-500">
                    {{ __('Farmer / producer — sell on the marketplace') }}
                </label>
            </div>
            <x-input-error :messages="$errors->get('account_type')" class="mt-2" />

            <div class="mt-4" x-show="type === 'farmer'" x-cloak>
                <x-input-label for="farm_name" :value="__('Farm / business name')" />
                <x-text-input id="farm_name" class="block mt-1 w-full" type="text" name="farm_name" :value="old('farm_name')" />
                <x-input-error :messages="$errors->get('farm_name')" class="mt-2" />
                <p class="mt-1 text-xs text-gray-500">{{ __('Farmer accounts are reviewed by our team before you can start selling.') }}</p>
            </div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
