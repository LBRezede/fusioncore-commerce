    <x-shop-layout>
    <div class="container mx-auto px-4 py-12">
        <header class="mb-8 text-center">
            <h1 class="font-serif text-3xl md:text-4xl mb-3">Nossa Loja</h1>
            <p class="text-gray-600 max-w-2xl mx-auto text-sm md:text-base">Explore nossa coleção completa de moda feminina, onde elegância e conforto se encontram.</p>
        </header>

        <div class="flex flex-col md:flex-row gap-8">
            <!-- Mobile Filters -->
            <div x-data="{ filtersOpen: false }" class="w-full md:hidden">
                <x-mobile-filters :categories="$categories" :products="$products" />
            </div>

            <!-- Desktop Sidebar / Filters -->
            <aside class="hidden md:block w-72 flex-shrink-0">
                <div class="sticky top-24 space-y-8">
                    <!-- Categories -->
                    <div>
                        <h3 class="font-serif text-lg font-medium text-gray-900 mb-4 pb-2 border-b">Categorias</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ route('products.index') }}" 
                                   class="block text-sm hover:text-brand-900 transition {{ !request('category') ? 'font-medium text-brand-900' : 'text-gray-600' }}">
                                    Todos os Produtos
                                </a>
                            </li>
                            @foreach($categories as $category)
                                <li>
                                    <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                                       class="block text-sm hover:text-brand-900 transition {{ request('category') == $category->slug ? 'font-medium text-brand-900' : 'text-gray-600' }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    
                    <!-- Price Range -->
                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="font-serif text-lg font-medium text-gray-900 mb-4">Faixa de Preço</h3>
                        <ul class="space-y-2">
                            <li>
                                <a href="{{ request()->fullUrlWithQuery(['price' => '0-100']) }}" 
                                   class="flex items-center justify-between text-sm {{ request('price') == '0-100' ? 'font-medium text-brand-900' : 'text-gray-600 hover:text-brand-900' }} transition">
                                    <span>Até R$ 100</span>
                                    <span class="text-xs text-gray-400">({{ $priceRanges['0-100'] ?? 0 }})</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ request()->fullUrlWithQuery(['price' => '100-200']) }}" 
                                   class="flex items-center justify-between text-sm {{ request('price') == '100-200' ? 'font-medium text-brand-900' : 'text-gray-600 hover:text-brand-900' }} transition">
                                    <span>R$ 100 - R$ 200</span>
                                    <span class="text-xs text-gray-400">({{ $priceRanges['100-200'] ?? 0 }})</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ request()->fullUrlWithQuery(['price' => '200-500']) }}" 
                                   class="flex items-center justify-between text-sm {{ request('price') == '200-500' ? 'font-medium text-brand-900' : 'text-gray-600 hover:text-brand-900' }} transition">
                                    <span>R$ 200 - R$ 500</span>
                                    <span class="text-xs text-gray-400">({{ $priceRanges['200-500'] ?? 0 }})</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ request()->fullUrlWithQuery(['price' => '500-']) }}" 
                                   class="flex items-center justify-between text-sm {{ request('price') == '500-' ? 'font-medium text-brand-900' : 'text-gray-600 hover:text-brand-900' }} transition">
                                    <span>Acima de R$ 500</span>
                                    <span class="text-xs text-gray-400">({{ $priceRanges['500-'] ?? 0 }})</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Sizes -->
                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="font-serif text-lg font-medium text-gray-900 mb-4">Tamanhos</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach(['PP', 'P', 'M', 'G', 'GG', 'XG'] as $size)
                                <a href="{{ request()->fullUrlWithQuery(['size' => $size]) }}" 
                                   class="px-3 py-1 border rounded text-sm {{ request('size') == $size ? 'bg-brand-900 text-white border-brand-900' : 'border-gray-300 text-gray-700 hover:bg-gray-50' }} transition">
                                    {{ $size }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Colors -->
                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="font-serif text-lg font-medium text-gray-900 mb-4">Cores</h3>
                        <div class="flex flex-wrap gap-3">
                            @foreach(['Preto', 'Branco', 'Vermelho', 'Azul', 'Verde', 'Amarelo', 'Rosa', 'Cinza'] as $color)
                                @php
                                    $colorMap = [
                                        'Preto' => 'bg-black',
                                        'Branco' => 'bg-white border border-gray-300',
                                        'Vermelho' => 'bg-red-600',
                                        'Azul' => 'bg-blue-600',
                                        'Verde' => 'bg-green-600',
                                        'Amarelo' => 'bg-yellow-400',
                                        'Rosa' => 'bg-pink-400',
                                        'Cinza' => 'bg-gray-400'
                                    ];
                                    $bgColor = $colorMap[$color] ?? 'bg-gray-200';
                                @endphp
                                <a href="{{ request()->fullUrlWithQuery(['color' => strtolower($color)]) }}" 
                                   class="w-8 h-8 rounded-full {{ $bgColor }} {{ request('color') == strtolower($color) ? 'ring-2 ring-offset-2 ring-brand-900' : '' }}" 
                                   title="{{ $color }}">
                                </a>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Clear Filters -->
                    @if(request()->hasAny(['category', 'price', 'size', 'color', 'sort', 'search']))
                        <div class="pt-4 border-t border-gray-100">
                            <a href="{{ route('products.index') }}" class="text-sm text-brand-900 hover:underline">Limpar todos os filtros</a>
                        </div>
                    @endif
                </div>
            </aside>

            <!-- Product Grid -->
            <div class="flex-1">
                <!-- Desktop Sort and Count -->
                <div class="hidden md:flex justify-between items-center mb-6">
                    <p class="text-sm text-gray-600">{{ $products->total() }} produtos encontrados</p>
                    <div class="flex items-center
                    <div class="flex items-center">
                        <span class="text-sm text-gray-600 mr-2">Ordenar por:</span>
                        <div class="relative">
                            <select 
                                onchange="window.location.href = this.value"
                                class="appearance-none bg-white border border-gray-300 rounded-md pl-3 pr-8 py-1.5 text-sm text-gray-700 focus:outline-none focus:ring-1 focus:ring-brand-500 focus:border-brand-500">
                                <option value="{{ request()->fullUrlWithQuery(['sort' => '']) }}" {{ !request('sort') ? 'selected' : '' }}>Mais relevantes</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Menor preço</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Maior preço</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mais novos</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                @if($products->isEmpty())
                    <div class="text-center py-20 bg-gray-50 rounded-lg">
                        <p class="text-gray-500 text-lg">Nenhum produto encontrado com os filtros selecionados.</p>
                        <a href="{{ route('products.index') }}" class="text-brand-900 underline mt-4 inline-block">Limpar filtros e ver todos os produtos</a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <article class="group bg-white rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow duration-300">
                                <a href="{{ route('products.show', $product) }}" class="block">
                                    <div class="overflow-hidden mb-3 aspect-[3/4] relative">
                                        @if($product->getFirstMediaUrl('images'))
                                            <img 
                                                src="{{ $product->getFirstMediaUrl('images') }}" 
                                                alt="{{ $product->name }}" 
                                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                                loading="lazy"
                                            >
                                        @else
                                            <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                        
                                        @if($product->stock == 1)
                                            <div class="absolute bottom-0 left-0 w-full bg-red-600/90 text-white text-xs font-bold text-center py-1.5 uppercase tracking-wider">
                                                Última peça
                                            </div>
                                        @elseif($product->is_new)
                                            <div class="absolute top-3 right-3 bg-brand-900 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                                                Novo
                                            </div>
                                        @elseif($product->sale_price)
                                            <div class="absolute top-3 right-3 bg-green-600 text-white text-xs font-bold px-2.5 py-1 rounded-full">
                                                {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}% OFF
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="p-4">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <h3 class="font-serif text-lg font-medium text-gray-900 mb-1 group-hover:text-brand-900 transition">{{ $product->name }}</h3>
                                                @if($product->category)
                                                    <p class="text-xs text-gray-500 mb-2">{{ $product->category->name }}</p>
                                                @endif
                                                
                                                @php
                                                    $colors = $product->variants->pluck('color')->filter()->unique();
                                                @endphp
                                                @if($colors->count() > 0)
                                                    <div class="flex space-x-1.5 mt-2">
                                                        @foreach($colors->take(3) as $color)
                                                            <span class="w-4 h-4 rounded-full border border-gray-200" style="background-color: {{ $color }};" title="{{ $color }}"></span>
                                                        @endforeach
                                                        @if($colors->count() > 3)
                                                            <span class="text-xs text-gray-500 self-center">+{{ $colors->count() - 3 }} mais</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <div class="text-right">
                                                @if($product->sale_price)
                                                    <span class="block text-sm text-gray-400 line-through">R$ {{ number_format($product->price, 2, ',', '.') }}</span>
                                                    <span class="block text-lg font-bold text-brand-900">R$ {{ number_format($product->sale_price, 2, ',', '.') }}</span>
                                                @else
                                                    <span class="block text-lg font-bold text-brand-900">R$ {{ number_format($product->price, 2, ',', '.') }}</span>
                                                @endif
                                                
                                                @if($product->stock > 0 && $product->stock <= 5)
                                                    <span class="text-xs text-amber-600 font-medium">Apenas {{ $product->stock }} em estoque</span>
                                                @elseif($product->stock > 5)
                                                    <span class="text-xs text-green-600 font-medium">Em estoque</span>
                                                @else
                                                    <span class="text-xs text-red-600 font-medium">Esgotado</span>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="mt-4 pt-4 border-t border-gray-100">
                                            <form action="{{ route('cart.add', $product) }}" method="POST" class="flex">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="w-full bg-brand-900 hover:bg-brand-800 text-white text-sm font-medium py-2.5 px-4 rounded transition-colors duration-200 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                                    </svg>
                                                    Adicionar
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </a>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-12">
                        {{ $products->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-shop-layout>