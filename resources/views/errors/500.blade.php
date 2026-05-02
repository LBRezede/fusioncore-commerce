<x-guest-layout>
    <div class="text-center">
        <h1 class="text-xl font-bold text-red-600 mb-4">500 | Server Error</h1>
        <div class="text-gray-600">
            {{ $message ?? 'An unexpected error occurred. Please try again later.' }}
        </div>
        <div class="mt-6">
            <a href="{{ url('/') }}" class="text-indigo-600 hover:text-indigo-900">
                Go back home
            </a>
        </div>
    </div>
</x-guest-layout>
