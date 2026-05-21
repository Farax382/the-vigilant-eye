<x-guest-layout>
    <div class="mb-4 text-sm text-gray-200">
        {{ __('This is a secure area. Confirm your password to continue.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Password')" class="text-white"/>
            <x-text-input id="password" class="block mt-1 w-full bg-white/20 text-white border-white/40 focus:border-blue-400"
                          type="password" name="password" required autofocus />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
        </div>

        <div class="flex justify-end mt-6">
            <x-primary-button class="bg-blue-600 hover:bg-blue-800 text-white px-6 py-3 rounded-xl">
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
