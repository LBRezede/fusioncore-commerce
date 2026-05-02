<x-shop-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Form -->
                <div>
                    <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
                        @csrf
                        
                        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
                            <h2 class="text-xl font-semibold mb-4">Dados Pessoais</h2>
                            
                            @guest
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Nome Completo</label>
                                <input type="text" name="guest_name" value="{{ old('guest_name') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="guest_email" value="{{ old('guest_email') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                            @else
                            <div class="mb-4">
                                <p class="text-gray-700">Logado como: <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})</p>
                            </div>
                            @endguest

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">CPF</label>
                                    <input type="text" name="customer_document" value="{{ old('customer_document') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="000.000.000-00" required>
                                </div>
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Telefone</label>
                                    <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="(00) 00000-0000" required>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
                            <h2 class="text-xl font-semibold mb-4">Endereço de Entrega</h2>
                            
                            <div class="grid grid-cols-3 gap-4">
                                 <div class="col-span-1 mb-4">
                                    <label class="block text-sm font-medium text-gray-700">CEP</label>
                                    <input type="text" name="address_zip" value="{{ old('address_zip') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                </div>
                                <div class="col-span-2 mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Rua</label>
                                    <input type="text" name="address_street" value="{{ old('address_street') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                </div>
                            </div>

                            <div class="grid grid-cols-3 gap-4">
                                <div class="col-span-1 mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Número</label>
                                    <input type="text" name="address_number" value="{{ old('address_number') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                </div>
                                <div class="col-span-2 mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Complemento</label>
                                    <input type="text" name="address_complement" value="{{ old('address_complement') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Bairro</label>
                                    <input type="text" name="address_neighborhood" value="{{ old('address_neighborhood') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                </div>
                                 <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700">Cidade</label>
                                    <input type="text" name="address_city" value="{{ old('address_city') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Estado (UF)</label>
                                <input type="text" name="address_state" value="{{ old('address_state') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" maxlength="2" required>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-md hover:bg-indigo-700 font-bold text-xl shadow-lg">
                            Pagar com Mercado Pago
                        </button>
                    </form>
                </div>

                <!-- Summary -->
                <div>
                    <div class="bg-white shadow-md rounded-lg p-6 sticky top-4">
                        <h2 class="text-xl font-semibold mb-4">Resumo do Pedido</h2>
                        <ul class="divide-y divide-gray-200 mb-4">
                            @foreach($cart as $item)
                                <li class="py-2 flex justify-between">
                                    <div>
                                        <span class="font-medium">{{ $item['name'] }}</span>
                                        <div class="text-sm text-gray-500">Qtd: {{ $item['quantity'] }}</div>
                                    </div>
                                    <span>R$ {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <div class="flex justify-between font-bold text-xl border-t pt-4">
                            <span>Total</span>
                            <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-shop-layout>
