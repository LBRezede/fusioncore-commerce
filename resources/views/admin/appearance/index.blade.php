<x-admin-layout>
    <x-slot name="header">
        {{ __('Aparência da Loja') }}
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Sidebar Config -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-4">Identidade Visual</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Logo Principal</label>
                                <div class="flex items-center space-x-4">
                                    <div class="h-12 w-12 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400">Logo</div>
                                    <button class="text-sm text-brand-600 hover:text-brand-900">Alterar</button>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Cor Primária</label>
                                <div class="flex items-center space-x-2">
                                    <input type="color" value="#2f3e34" class="h-8 w-8 rounded border border-gray-300 p-0">
                                    <span class="text-sm text-gray-600">#2f3e34</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                        <h3 class="font-bold text-gray-900 mb-4">Banner Principal</h3>
                        <div class="space-y-4">
                            <div class="aspect-video bg-gray-200 rounded-md flex items-center justify-center text-gray-400">
                                Preview Imagem
                            </div>
                            <button class="w-full px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">Upload Nova Imagem</button>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Texto Destaque</label>
                                <input type="text" value="Moda feminina inspirada em Búzios" class="w-full border-gray-300 rounded-md shadow-sm text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Live Preview (Placeholder) -->
                <div class="lg:col-span-2">
                    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 h-full">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-gray-900">Pré-visualização</h3>
                            <div class="flex space-x-2">
                                <button class="p-1 text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></button>
                                <button class="p-1 text-gray-400 hover:text-gray-600"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg></button>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg h-[500px] flex items-center justify-center bg-gray-50">
                            <p class="text-gray-400">A visualização em tempo real será carregada aqui...</p>
                        </div>
                        <div class="mt-6 flex justify-end">
                            <button class="px-6 py-2 bg-brand-900 text-white rounded-md font-medium hover:bg-brand-800">Salvar Alterações</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
