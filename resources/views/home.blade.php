<x-shop-layout>
<main class="home"> 
  <!-- HERO --> 
  <section class="hero"> 
    <div class="hero-bg"></div> 
    <div class="container hero-content ml-auto text-right" data-reveal> 
      <h1> 
        Moda feminina<br> 
        <em>inspirada em Búzios</em> 
      </h1> 
      <p class="ml-auto"> 
        Elegância leve, tecidos fluidos e o luxo silencioso 
        de viver o verão o ano inteiro. 
      </p> 
      <div class="hero-actions"> 
        <a href="#collections" class="btn btn-primary bg-brand-900 text-white px-8 py-3 rounded-full hover:bg-brand-700 transition">Ver Coleção</a> 
        <a href="{{ route('contact.index') }}" class="btn btn-outline border border-brand-900 text-brand-900 px-8 py-3 rounded-full hover:bg-brand-50 transition ml-4">Fale Conosco</a> 
      </div> 
    </div> 
  </section>  
  <!-- MANIFESTO --> 
  <section class="manifesto"> 
    <div class="container manifesto-grid" data-reveal> 
      <div class="manifesto-image"></div> 
      <div class="manifesto-text"> 
        <span class="eyebrow uppercase tracking-widest text-sm mb-4 block">Nossa Essência</span> 
        <h2 class="font-serif text-4xl mb-6">Leveza, elegância<br><em>e liberdade</em></h2> 
        <p class="text-lg leading-relaxed"> 
          Criamos peças que respiram com você. 
          Tecidos naturais, tons suaves e um design 
          que celebra o feminino com sofisticação. 
        </p> 
      </div> 
    </div> 
  </section> 
  <!-- CURADORIA --> 
  <section id="collections" class="collections"> 
    <div class="container" data-reveal> 
      <header class="section-header text-center mb-12"> 
        <h2 class="font-serif text-3xl">Curadoria da Estação</h2> 
        <span class="block w-12 h-px bg-current mx-auto mt-4"></span> 
      </header> 
      <div class="collections-grid"> 
        @foreach($featuredProducts->take(3) as $product)
            <article class="collection {{ $loop->first ? 'featured' : '' }} group cursor-pointer">
                <a href="{{ route('products.show', $product) }}" class="block w-full h-full">
                    <div class="overflow-hidden mb-4 aspect-[3/4]">
                        @if($product->getFirstMediaUrl('images'))
                            <img src="{{ $product->getFirstMediaUrl('images') }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition duration-700 group-hover:scale-105">
                        @else
                             <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">Sem imagem</div>
                        @endif
                        
                        @if($product->stock == 1)
                            <div class="absolute bottom-0 left-0 w-full bg-red-600/90 text-white text-xs font-bold text-center py-1 uppercase tracking-wider">
                                Última peça
                            </div>
                        @endif
                    </div>
                    <div class="collection-info text-center">
                        <h3 class="font-serif text-xl italic">{{ $product->name }}</h3>
                    </div>
                </a>
            </article>
        @endforeach
      </div> 
    </div> 
  </section> 
  <!-- PRODUTOS --> 
  <section class="products-highlight"> 
    <div class="container" data-reveal> 
      <header class="section-header text-center mb-12"> 
        <h2 class="font-serif text-3xl">Destaques</h2> 
      </header> 
      <div class="products-grid"> 
        <!-- cards reais do backend --> 
        @foreach($latestProducts as $product)
            <article class="product-card group">
                <a href="{{ route('products.show', $product) }}">
                    <figure class="product-image overflow-hidden mb-4 relative aspect-[3/4]">
                        @if($product->getFirstMediaUrl('images'))
                            <img src="{{ $product->getFirstMediaUrl('images') }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">Sem imagem</div>
                        @endif
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/5 transition"></div>
                        
                        @if($product->stock == 1)
                            <div class="absolute bottom-0 left-0 w-full bg-red-600/90 text-white text-xs font-bold text-center py-1 uppercase tracking-wider z-10">
                                Última peça
                            </div>
                        @endif
                    </figure>
                    <div class="product-info text-left">
                        <h3 class="text-lg font-serif">{{ $product->name }}</h3>
                        <span class="price block text-sm tracking-wide text-brand-900 font-medium mt-1">R$ {{ number_format($product->price, 2, ',', '.') }}</span>
                    </div>
                </a>
            </article>
        @endforeach
      </div> 
    </div> 
  </section> 
  <!-- BENEFÍCIOS --> 
  <section class="benefits"> 
    <div class="container benefits-grid" data-reveal> 
      <div class="benefit"> 
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 mx-auto mb-4 text-brand-900">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
        </svg>
        <h3 class="font-serif text-xl mb-2">Pagamento Seguro</h3> 
        <p class="text-sm opacity-80">Checkout protegido e confiável</p> 
      </div> 
      <div class="benefit"> 
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 mx-auto mb-4 text-brand-900">
          <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 0 0-3.213-9.193 2.056 2.056 0 0 0-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 0 0-10.026 0 1.106 1.106 0 0 0-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
        </svg>
        <h3 class="font-serif text-xl mb-2">Entrega Rápida</h3> 
        <p class="text-sm opacity-80">Envio ágil para todo o Brasil</p> 
      </div> 
      <div class="benefit"> 
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 mx-auto mb-4 text-brand-900">
          <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.563.563 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.563.563 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
        </svg>
        <h3 class="font-serif text-xl mb-2">Qualidade Premium</h3> 
        <p class="text-sm opacity-80">Tecidos nobres e acabamento impecável</p> 
      </div> 
    </div> 
  </section> 
  <!-- NEWSLETTER --> 
  <section class="newsletter py-24"> 
    <div class="container newsletter-box text-center max-w-2xl mx-auto" data-reveal> 
      <h2 class="font-serif text-3xl mb-4">Receba novidades exclusivas</h2> 
      <p class="mb-8 opacity-80">Lançamentos, pré-vendas e inspirações</p> 
      <form class="flex gap-4 max-w-md mx-auto"> 
        <input type="email" placeholder="Seu melhor e-mail" class="flex-1 border-b border-brand-900 bg-transparent py-2 px-4 focus:outline-none placeholder-brand-900/50"> 
        <button type="submit" class="uppercase tracking-widest text-xs font-bold border-b border-brand-900 pb-2 hover:opacity-70 transition">Quero Receber</button> 
      </form> 
    </div> 
  </section> 
</main>

<script>
document.addEventListener('DOMContentLoaded', () => { 
   const reveal = document.querySelectorAll('[data-reveal]'); 
 
   const observer = new IntersectionObserver(entries => { 
     entries.forEach(entry => { 
       if (entry.isIntersecting) { 
         entry.target.classList.add('visible'); 
       } 
     }); 
   }, { threshold: 0.2 }); 
 
   reveal.forEach(el => observer.observe(el)); 
 }); 
</script>
</x-shop-layout>