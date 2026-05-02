<x-admin-layout>
    <x-slot name="header">
        {{ __('Planejamento de Coleção') }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end mb-6">
                <button class="px-4 py-2 bg-brand-900 text-white rounded-md text-sm font-medium hover:bg-brand-800">
                    + Nova Coleção
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Card Coleção Ativa -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-brand-500">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="text-xs font-semibold text-brand-600 uppercase tracking-wide bg-brand-50 px-2 py-1 rounded">Em Vigor</span>
                                <h3 class="text-xl font-bold text-gray-900 mt-2">Verão 2026: Búzios Essence</h3>
                                <p class="text-sm text-gray-500 mt-1">Lançamento: 01/12/2025</p>
                            </div>
                            <div class="relative h-16 w-16 bg-gray-200 rounded-md overflow-hidden">
                                <!-- Placeholder Image -->
                                <div class="absolute inset-0 flex items-center justify-center text-gray-400 text-xs">IMG</div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span>Progresso de Vendas</span>
                                <span>65%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-brand-600 h-2.5 rounded-full" style="width: 65%"></div>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end gap-2">
                            <button class="text-gray-600 hover:text-brand-900 text-sm font-medium">Editar</button>
                            <button class="text-brand-900 hover:text-brand-700 text-sm font-medium">Gerenciar Produtos</button>
                        </div>
                    </div>
                </div>

                <!-- Card Coleção Futura -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide bg-gray-100 px-2 py-1 rounded">Planejamento</span>
                                <h3 class="text-xl font-bold text-gray-900 mt-2">Outono/Inverno 2026</h3>
                                <p class="text-sm text-gray-500 mt-1">Previsão: 15/03/2026</p>
                            </div>
                            <div class="relative h-16 w-16 bg-gray-200 rounded-md overflow-hidden">
                                <div class="absolute inset-0 flex items-center justify-center text-gray-400 text-xs">IMG</div>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-3 gap-4 text-center">
                            <div class="bg-gray-50 p-2 rounded">
                                <span class="block text-lg font-bold text-gray-900">12</span>
                                <span class="text-xs text-gray-500">Peças Piloto</span>
                            </div>
                            <div class="bg-gray-50 p-2 rounded">
                                <span class="block text-lg font-bold text-gray-900">5</span>
                                <span class="text-xs text-gray-500">Aprovados</span>
                            </div>
                            <div class="bg-gray-50 p-2 rounded">
                                <span class="block text-lg font-bold text-gray-900">0</span>
                                <span class="text-xs text-gray-500">Produção</span>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end gap-2">
                            <button class="text-brand-900 hover:text-brand-700 text-sm font-medium">Continuar Planejamento</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
