<x-admin-layout>
    <x-slot name="header">
        {{ __('Dashboard Geral') }}
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider mb-2">Vendas Hoje</h3>
            <p class="text-3xl font-bold text-gray-900">R$ 1.240,00</p>
            <span class="text-green-500 text-sm font-medium mt-2 block">↑ 12% vs ontem</span>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider mb-2">Pedidos Pendentes</h3>
            <p class="text-3xl font-bold text-gray-900">8</p>
            <span class="text-yellow-500 text-sm font-medium mt-2 block">Aguardando despacho</span>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider mb-2">Ticket Médio</h3>
            <p class="text-3xl font-bold text-gray-900">R$ 345,00</p>
            <span class="text-gray-400 text-sm font-medium mt-2 block">Últimos 30 dias</span>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider mb-2">Novos Clientes</h3>
            <p class="text-3xl font-bold text-gray-900">12</p>
            <span class="text-green-500 text-sm font-medium mt-2 block">↑ 5% essa semana</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Últimos Pedidos</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Cliente</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Placeholder Data -->
                        <tr class="border-b">
                            <td class="px-4 py-3">#1024</td>
                            <td class="px-4 py-3">Ana Silva</td>
                            <td class="px-4 py-3">R$ 450,00</td>
                            <td class="px-4 py-3"><span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Pago</span></td>
                        </tr>
                        <tr class="border-b">
                            <td class="px-4 py-3">#1023</td>
                            <td class="px-4 py-3">Beatriz Costa</td>
                            <td class="px-4 py-3">R$ 280,00</td>
                            <td class="px-4 py-3"><span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded">Pendente</span></td>
                        </tr>
                         <tr class="border-b">
                            <td class="px-4 py-3">#1022</td>
                            <td class="px-4 py-3">Carla Dias</td>
                            <td class="px-4 py-3">R$ 890,00</td>
                            <td class="px-4 py-3"><span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Enviado</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-4 text-right">
                <a href="{{ route('admin.orders.index') }}" class="text-brand-600 hover:text-brand-800 text-sm font-medium">Ver todos pedidos &rarr;</a>
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Atalhos Rápidos</h3>
             <div class="grid grid-cols-2 gap-4">
                <a href="{{ route('admin.products.create') }}" class="p-4 border border-gray-200 rounded hover:bg-gray-50 transition flex flex-col items-center justify-center text-center">
                    <svg class="w-8 h-8 text-brand-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    <span class="text-sm font-medium text-gray-900">Novo Produto</span>
                </a>
                 <a href="{{ route('admin.shipping.index') }}" class="p-4 border border-gray-200 rounded hover:bg-gray-50 transition flex flex-col items-center justify-center text-center">
                    <svg class="w-8 h-8 text-brand-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    <span class="text-sm font-medium text-gray-900">Despachar Pedidos</span>
                </a>
                 <a href="{{ route('admin.collections.index') }}" class="p-4 border border-gray-200 rounded hover:bg-gray-50 transition flex flex-col items-center justify-center text-center">
                    <svg class="w-8 h-8 text-brand-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span class="text-sm font-medium text-gray-900">Planejar Coleção</span>
                </a>
                 <a href="{{ route('admin.appearance.index') }}" class="p-4 border border-gray-200 rounded hover:bg-gray-50 transition flex flex-col items-center justify-center text-center">
                    <svg class="w-8 h-8 text-brand-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="text-sm font-medium text-gray-900">Banners Home</span>
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>
