<x-admin-layout>
    <x-slot name="header">
        {{ __('Gestão Financeira') }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider mb-2">Receita Total (Mês)</h3>
                    <p class="text-3xl font-bold text-gray-900">R$ 45.240,00</p>
                    <span class="text-green-500 text-sm font-medium mt-2 block">↑ 8% vs mês anterior</span>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider mb-2">Despesas</h3>
                    <p class="text-3xl font-bold text-gray-900">R$ 12.100,00</p>
                    <span class="text-red-500 text-sm font-medium mt-2 block">↑ 2% vs mês anterior</span>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <h3 class="text-gray-500 text-sm font-medium uppercase tracking-wider mb-2">Lucro Líquido</h3>
                    <p class="text-3xl font-bold text-green-600">R$ 33.140,00</p>
                    <span class="text-green-500 text-sm font-medium mt-2 block">↑ 10% margem</span>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-900">Transações Recentes</h3>
                        <div class="flex gap-2">
                             <button class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-md text-sm font-medium hover:bg-gray-50">Exportar Relatório</button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descrição</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categoria</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">03/02/2026</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Venda #12345</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Vendas</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-600">+ R$ 240,00</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Concluído</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">02/02/2026</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Pagamento Fornecedor XYZ</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Despesa Operacional</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-red-600">- R$ 1.500,00</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Processado</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
