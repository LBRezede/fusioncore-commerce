<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Produto') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Nome</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Descrição</label>
                            <textarea name="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $product->description) }}</textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Preço</label>
                                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Estoque</label>
                                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Categorias</label>
                            <select name="categories[]" multiple class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ in_array($category->id, $product->categories->pluck('id')->toArray()) ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Segure Ctrl (ou Cmd) para selecionar múltiplas.</p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Imagem</label>
                            @if($product->hasMedia('images'))
                                <div class="mb-2">
                                    <img src="{{ $product->getFirstMediaUrl('images') }}" alt="" class="h-20 w-20 object-cover rounded">
                                </div>
                            @endif
                            <input type="file" name="image" class="mt-1 block w-full">
                        </div>
                        
                        <div class="mb-4">
                             <label class="inline-flex items-center">
                                <input type="checkbox" name="has_variants" value="1" {{ $product->has_variants ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" id="has_variants_check">
                                <span class="ml-2 text-sm text-gray-600">Possui Variações?</span>
                            </label>
                        </div>

                        <!-- Variants Section -->
                        <div id="variants-section" class="mb-6 border-t pt-4" style="{{ $product->has_variants ? '' : 'display: none;' }}">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Variações (Tamanho / Estoque)</h3>
                            
                            <div class="bg-gray-50 p-4 rounded-md" x-data="{
                                variants: {{ $product->variants->count() > 0 ? $product->variants->map(function($v){ return ['id' => $v->id, 'size' => $v->size, 'stock' => $v->stock, 'price' => $v->price]; }) : collect([['id' => null, 'size' => '', 'stock' => 0, 'price' => $product->price]]) }},
                                addVariant() {
                                    this.variants.push({ id: null, size: '', stock: 0, price: {{ $product->price }} });
                                },
                                removeVariant(index) {
                                    this.variants.splice(index, 1);
                                }
                            }">
                                <template x-for="(variant, index) in variants" :key="index">
                                    <div class="flex gap-4 mb-4 items-end">
                                        <input type="hidden" :name="'variants['+index+'][id]'" :value="variant.id">
                                        
                                        <div class="w-1/4">
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Tamanho</label>
                                            <input type="text" :name="'variants['+index+'][size]'" x-model="variant.size" placeholder="Ex: P, M, G" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        </div>
                                        
                                        <div class="w-1/4">
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Estoque</label>
                                            <input type="number" :name="'variants['+index+'][stock]'" x-model="variant.stock" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        </div>

                                        <div class="w-1/4">
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Preço (Opcional)</label>
                                            <input type="number" step="0.01" :name="'variants['+index+'][price]'" x-model="variant.price" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                        </div>

                                        <div class="pb-1">
                                            <button type="button" @click="removeVariant(index)" class="text-red-600 hover:text-red-900 text-sm font-medium">Remover</button>
                                        </div>
                                    </div>
                                </template>
                                
                                <button type="button" @click="addVariant()" class="mt-2 text-sm text-indigo-600 hover:text-indigo-900 font-medium flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Adicionar Variação
                                </button>
                            </div>
                        </div>
                        
                        <script>
                            document.getElementById('has_variants_check').addEventListener('change', function() {
                                document.getElementById('variants-section').style.display = this.checked ? 'block' : 'none';
                            });
                        </script>

                        <div class="flex justify-end">
                            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Atualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
