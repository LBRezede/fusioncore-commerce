<x-shop-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pedido Confirmado') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-center">
                    <div class="mb-6">
                        <svg class="mx-auto h-16 w-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold mb-4">Obrigado pelo seu pedido!</h3>
                    <p class="text-gray-600 mb-8">Seu pagamento está sendo processado. Você receberá um e-mail com os detalhes do pedido em breve.</p>
                    <a href="{{ route('home') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-md hover:bg-indigo-700 font-bold">
                        Continuar Comprando
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-shop-layout>
