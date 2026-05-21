<x-guest-layout>
    <div class="mb-4 text-gray-200">
        {{ __('Please verify your email before continuing.') }}
    </div>

    <div class="flex justify-between items-center mt-6">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="bg-blue-600 hover:bg-blue-800 text-white px-6 py-3 rounded-xl">
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="underline text-white hover:text-blue-300">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
