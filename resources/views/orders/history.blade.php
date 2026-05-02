<x-shop-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="font-serif text-3xl mb-8">Meus Pedidos</h2>

            @if($orders->count() > 0)
                <div class="space-y-6">
                    @foreach($orders as $order)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-6">
                            <div class="flex flex-col md:flex-row justify-between md:items-center mb-4">
                                <div>
                                    <h3 class="text-lg font-medium text-gray-900">Pedido #{{ $order->id }}</h3>
                                    <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="mt-4 md:mt-0">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($order->status === 'paid' || $order->status === 'completed') bg-green-100 text-green-800
                                        @elseif($order->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="border-t border-gray-100 pt-4">
                                <p class="text-gray-600 mb-2"><span class="font-medium">Total:</span> R$ {{ number_format($order->total, 2, ',', '.') }}</p>
                                <div class="text-sm text-gray-500">
                                    <p>{{ $order->items->count() }} itens</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-12 text-center">
                    <p class="text-gray-500 mb-4">Você ainda não fez nenhum pedido.</p>
                    <a href="{{ route('home') }}" class="text-brand-900 font-medium hover:underline">Ir para a loja</a>
                </div>
            @endif
        </div>
    </div>
</x-shop-layout>