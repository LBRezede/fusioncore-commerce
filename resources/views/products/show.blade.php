<x-shop-layout>
    @push('meta')
        <meta name="description" content="{{ Str::limit($product->description, 160) }}">
        <meta name="keywords" content="{{ $product->name }}, {{ $product->categories->pluck('name')->join(', ') }}, loja online">
        <meta property="og:title" content="{{ $product->name }}">
        <meta property="og:description" content="{{ Str::limit($product->description, 160) }}">
        <meta property="og:image" content="{{ $product->getFirstMediaUrl('images') }}">
        <meta property="og:price:amount" content="{{ $product->price }}">
        <meta property="og:price:currency" content="BRL">
    @endpush

    <div class="bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
            <div class="lg:grid lg:grid-cols-2 lg:gap-x-16 lg:items-start">
                <!-- Image Gallery (Esquerda Grande) -->
                <div class="flex flex-col gap-4">
                    <div class="w-full aspect-[3/4] bg-brand-50 overflow-hidden relative group">
                        @if($product->hasMedia('images'))
                            <img src="{{ $product->getFirstMediaUrl('images') }}" alt="{{ $product->name }}" class="w-full h-full object-center object-cover hover:scale-105 transition-transform duration-[1.5s] ease-out">
                        @else
                            <div class="flex items-center justify-center h-full w-full text-brand-200 bg-brand-50">
                                <svg class="h-24 w-24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4">
                             <span class="bg-white/90 backdrop-blur-sm px-4 py-2 text-xs uppercase tracking-widest text-brand-900 font-bold shadow-sm">Novo</span>
                        </div>
                    </div>
                </div>

                <!-- Product Info (Direita Fixa) -->
                <div class="mt-10 px-4 sm:px-0 sm:mt-16 lg:mt-0 sticky top-24">
                    @if($product->categories->count() > 0)
                        <nav aria-label="Breadcrumb" class="mb-6">
                            <ol role="list" class="flex items-center space-x-2 text-xs uppercase tracking-widest text-gray-400">
                                @foreach($product->categories as $category)
                                    <li>
                                        <a href="#" class="hover:text-brand-600 transition-colors">
                                            {{ $category->name }}
                                        </a>
                                    </li>
                                    @if(!$loop->last)
                                        <span class="text-gray-300">/</span>
                                    @endif
                                @endforeach
                            </ol>
                        </nav>
                    @endif

                    <h1 class="text-4xl md:text-5xl font-serif text-brand-900 leading-tight mb-6">{{ $product->name }}</h1>

                    <div class="flex items-baseline mb-8 border-b border-brand-100 pb-8">
                        <p class="text-3xl text-brand-600 font-light">R$ {{ number_format($product->price, 2, ',', '.') }}</p>
                        <span class="ml-4 text-sm text-gray-400 font-light">Em até 6x sem juros</span>
                        
                        @if($product->stock == 1 && !$product->has_variants)
                            <span class="ml-auto bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded border border-red-400">Última peça!</span>
                        @endif
                    </div>

                    <div class="prose prose-brand text-gray-600 font-light mb-10 leading-relaxed text-lg">
                        <p>{{ $product->description }}</p>
                    </div>

                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        
                        @if($product->has_variants && $product->variants->count() > 0)
                            <div class="mb-10">
                                <label for="variant_id" class="block text-xs font-bold uppercase tracking-widest text-brand-900 mb-4">Selecione a Variação</label>
                                
                                <div class="relative">
                                    <select id="variant_id" name="variant_id" class="block w-full border-brand-200 focus:border-brand-500 focus:ring-brand-500 py-4 pl-4 pr-10 text-base bg-white text-brand-900 appearance-none cursor-pointer" required>
                                        <option value="">Escolha uma opção...</option>
                                        @foreach($product->variants as $variant)
                                            <option value="{{ $variant->id }}">
                                                {{ $variant->size }} {{ $variant->color && $variant->color != 'Padrão' ? '- ' . $variant->color : '' }} 
                                                ({{ $variant->stock > 0 ? 'Disponível' : 'Esgotado' }})
                                                - R$ {{ number_format($variant->price ?? $product->price, 2, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-brand-500">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="flex flex-col gap-6">
                            <div class="flex gap-4">
                                <div class="w-24">
                                    <label for="quantity" class="sr-only">Quantidade</label>
                                    <div class="relative">
                                        <select id="quantity" name="quantity" class="block w-full border-brand-200 focus:border-brand-500 focus:ring-brand-500 py-4 pl-4 pr-8 text-center appearance-none bg-white text-brand-900">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-500">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                    </div>
                                </div>
                                <!-- Botão Suave e Largo (Sem vermelho, cor suave) -->
                                <button type="submit" class="flex-1 bg-brand-600 border border-transparent py-4 px-8 flex items-center justify-center text-sm font-medium text-white hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 uppercase tracking-widest transition-all shadow-md hover:shadow-lg">
                                    Adicionar ao Carrinho
                                </button>
                            </div>
                            
                            <!-- Ícones de Confiança e Texto Seguro -->
                            <div class="flex items-center justify-center gap-2 text-brand-400 mt-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                <span class="text-xs text-gray-500 uppercase tracking-wider font-medium">Compra 100% segura</span>
                            </div>
                        </div>
                    </form>

                    <!-- Trust Signals (Minimalista) -->
                    <div class="grid grid-cols-3 gap-6 mt-12 border-t border-brand-100 pt-8">
                        <div class="text-center group">
                            <div class="text-brand-300 mb-3 flex justify-center group-hover:text-brand-500 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                            </div>
                            <span class="block text-[10px] uppercase tracking-widest font-bold text-brand-900">Entrega Rápida</span>
                        </div>
                        <div class="text-center group">
                            <div class="text-brand-300 mb-3 flex justify-center group-hover:text-brand-500 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            </div>
                            <span class="block text-[10px] uppercase tracking-widest font-bold text-brand-900">Troca Fácil</span>
                        </div>
                        <div class="text-center group">
                            <div class="text-brand-300 mb-3 flex justify-center group-hover:text-brand-500 transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                            </div>
                            <span class="block text-[10px] uppercase tracking-widest font-bold text-brand-900">6x Sem Juros</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-shop-layout>