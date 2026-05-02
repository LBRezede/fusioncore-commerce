<div class="block md:hidden mb-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-medium text-gray-900">Filtros</h3>
        <button type="button" 
                @click="filtersOpen = !filtersOpen" 
                class="text-sm font-medium text-brand-900 hover:text-brand-700">
            <span x-text="filtersOpen ? 'Ocultar' : 'Mostrar'"></span> filtros
        </button>
    </div>
    
    <div x-show="filtersOpen" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="bg-white p-4 rounded-lg shadow mb-6">
        <div class="space-y-4">
            <!-- Category Filter -->
            <div>
                <h4 class="text-sm font-medium text-gray-900 mb-2">Categorias</h4>
                <div class="space-y-2">
                    <div class="flex items-center">
                        <a href="{{ route('products.index') }}" 
                           class="text-sm {{ !request('category') ? 'font-medium text-brand-900' : 'text-gray-600' }} hover:text-brand-900">
                            Todos os Produtos
                        </a>
                    </div>
                    @foreach($categories as $category)
                        <div class="flex items-center">
                            <a href="{{ route('products.index', ['category' => $category->slug]) }}" 
                               class="text-sm {{ request('category') == $category->slug ? 'font-medium text-brand-900' : 'text-gray-600' }} hover:text-brand-900">
                                {{ $category->name }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Price Range Filter -->
            <div class="pt-4 border-t border-gray-200">
                <h4 class="text-sm font-medium text-gray-900 mb-2">Faixa de Preço</h4>
                <div class="space-y-2">
                    <div class="flex items-center">
                        <a href="{{ request()->fullUrlWithQuery(['price' => '0-100']) }}" 
                           class="text-sm {{ request('price') == '0-100' ? 'font-medium text-brand-900' : 'text-gray-600' }} hover:text-brand-900">
                            Até R$ 100
                        </a>
                    </div>
                    <div class="flex items-center">
                        <a href="{{ request()->fullUrlWithQuery(['price' => '100-200']) }}" 
                           class="text-sm {{ request('price') == '100-200' ? 'font-medium text-brand-900' : 'text-gray-600' }} hover:text-brand-900">
                            R$ 100 - R$ 200
                        </a>
                    </div>
                    <div class="flex items-center">
                        <a href="{{ request()->fullUrlWithQuery(['price' => '200-500']) }}" 
                           class="text-sm {{ request('price') == '200-500' ? 'font-medium text-brand-900' : 'text-gray-600' }} hover:text-brand-900">
                            R$ 200 - R$ 500
                        </a>
                    </div>
                    <div class="flex items-center">
                        <a href="{{ request()->fullUrlWithQuery(['price' => '500-']) }}" 
                           class="text-sm {{ request('price') == '500-' ? 'font-medium text-brand-900' : 'text-gray-600' }} hover:text-brand-900">
                            Acima de R$ 500
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Size Filter -->
            <div class="pt-4 border-t border-gray-200">
                <h4 class="text-sm font-medium text-gray-900 mb-2">Tamanhos</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach(['PP', 'P', 'M', 'G', 'GG', 'XG'] as $size)
                        <a href="{{ request()->fullUrlWithQuery(['size' => $size]) }}" 
                           class="px-3 py-1 border rounded text-sm {{ request('size') == $size ? 'bg-brand-900 text-white border-brand-900' : 'border-gray-300 text-gray-700 hover:bg-gray-50' }}">
                            {{ $size }}
                        </a>
                    @endforeach
                </div>
            </div>
            
            <!-- Color Filter -->
            <div class="pt-4 border-t border-gray-200">
                <h4 class="text-sm font-medium text-gray-900 mb-2">Cores</h4>
                <div class="flex flex-wrap gap-2">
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
                <div class="pt-4 border-t border-gray-200">
                    <a href="{{ route('products.index') }}" class="text-sm text-brand-900 hover:underline">Limpar todos os filtros</a>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Active Filters -->
    <div class="flex flex-wrap gap-2 mb-4">
        @if(request('category'))
            @php
                $currentCategory = $categories->firstWhere('slug', request('category'));
            @endphp
            @if($currentCategory)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-100 text-brand-800">
                    {{ $currentCategory->name }}
                    <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="ml-1.5 inline-flex items-center justify-center h-4 w-4 rounded-full bg-brand-200 text-brand-900 hover:bg-brand-300">
                        <span class="sr-only">Remover filtro</span>
                        <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                            <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                        </svg>
                    </a>
                </span>
            @endif
        @endif
        
        @if(request('price'))
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-100 text-brand-800">
                @if(request('price') == '0-100') Até R$ 100
                @elseif(request('price') == '100-200') R$ 100 - R$ 200
                @elseif(request('price') == '200-500') R$ 200 - R$ 500
                @elseif(request('price') == '500-') Acima de R$ 500
                @endif
                <a href="{{ request()->fullUrlWithQuery(['price' => null]) }}" class="ml-1.5 inline-flex items-center justify-center h-4 w-4 rounded-full bg-brand-200 text-brand-900 hover:bg-brand-300">
                    <span class="sr-only">Remover filtro</span>
                    <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                        <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                    </svg>
                </a>
            </span>
        @endif
        
        @if(request('size'))
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-100 text-brand-800">
                Tamanho: {{ strtoupper(request('size')) }}
                <a href="{{ request()->fullUrlWithQuery(['size' => null]) }}" class="ml-1.5 inline-flex items-center justify-center h-4 w-4 rounded-full bg-brand-200 text-brand-900 hover:bg-brand-300">
                    <span class="sr-only">Remover filtro</span>
                    <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                        <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                    </svg>
                </a>
            </span>
        @endif
        
        @if(request('color'))
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-100 text-brand-800">
                Cor: {{ ucfirst(request('color')) }}
                <a href="{{ request()->fullUrlWithQuery(['color' => null]) }}" class="ml-1.5 inline-flex items-center justify-center h-4 w-4 rounded-full bg-brand-200 text-brand-900 hover:bg-brand-300">
                    <span class="sr-only">Remover filtro</span>
                    <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                        <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                    </svg>
                </a>
            </span>
        @endif
        
        @if(request('sort'))
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-100 text-brand-800">
                Ordenar: {{ 
                    request('sort') == 'price_asc' ? 'Menor preço' : 
                    (request('sort') == 'price_desc' ? 'Maior preço' : 
                    (request('sort') == 'newest' ? 'Mais novos' : 'Mais relevantes')) 
                }}
                <a href="{{ request()->fullUrlWithQuery(['sort' => null]) }}" class="ml-1.5 inline-flex items-center justify-center h-4 w-4 rounded-full bg-brand-200 text-brand-900 hover:bg-brand-300">
                    <span class="sr-only">Remover ordenação</span>
                    <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                        <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                    </svg>
                </a>
            </span>
        @endif
        
        @if(request('search'))
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-100 text-brand-800">
                Busca: "{{ request('search') }}"
                <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}" class="ml-1.5 inline-flex items-center justify-center h-4 w-4 rounded-full bg-brand-200 text-brand-900 hover:bg-brand-300">
                    <span class="sr-only">Remover busca</span>
                    <svg class="h-2 w-2" stroke="currentColor" fill="none" viewBox="0 0 8 8">
                        <path stroke-linecap="round" stroke-width="1.5" d="M1 1l6 6m0-6L1 7" />
                    </svg>
                </a>
            </span>
        @endif
    </div>
    
    <!-- Sort by -->
    <div class="flex justify-between items-center mb-4">
        <p class="text-sm text-gray-600">{{ $products->total() }} produtos encontrados</p>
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
