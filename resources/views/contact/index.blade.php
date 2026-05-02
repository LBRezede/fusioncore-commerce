<x-shop-layout>
    <div class="bg-brand-50 min-h-screen">
        <!-- Header Decorativo -->
        <div class="relative h-[40vh] w-full bg-brand-200 overflow-hidden flex items-center justify-center">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?q=80&w=2000&auto=format&fit=crop" 
                     alt="Contato FusionCore" 
                     class="w-full h-full object-cover opacity-80">
                <div class="absolute inset-0 bg-brand-900/20 mix-blend-multiply"></div>
            </div>
            <div class="relative z-10 text-center">
                <h1 class="font-serif text-4xl md:text-6xl text-white mb-4">Fale Conosco</h1>
                <p class="text-white/90 text-lg font-light tracking-wide uppercase text-sm">Estamos aqui para você</p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 -mt-20 relative z-20">
            <div class="bg-white shadow-xl grid grid-cols-1 md:grid-cols-2">
                <!-- Contact Info (Esquerda - Escuro/Marca) -->
                <div class="bg-brand-900 text-white p-12 md:p-16 flex flex-col justify-between">
                    <div>
                        <span class="text-brand-400 uppercase tracking-widest text-xs font-bold mb-6 block">Canais de Atendimento</span>
                        <h2 class="font-serif text-3xl md:text-4xl leading-tight mb-8">
                            Vamos conversar sobre <br/><span class="italic text-brand-300">seu estilo?</span>
                        </h2>
                        <p class="text-brand-100 font-light leading-relaxed mb-12">
                            Seja para dúvidas sobre tamanhos, status do pedido ou apenas para compartilhar sua experiência FusionCore. Nossa equipe está pronta para te ouvir com toda atenção.
                        </p>
                    </div>

                    <div class="space-y-8">
                        <div class="flex items-start group">
                            <div class="text-brand-400 mt-1 group-hover:text-white transition">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-sm font-bold uppercase tracking-widest text-brand-300">Email</h4>
                                <p class="mt-1 text-white font-light text-lg">contato@fusioncore.com.br</p>
                            </div>
                        </div>

                        <div class="flex items-start group">
                            <div class="text-brand-400 mt-1 group-hover:text-white transition">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-sm font-bold uppercase tracking-widest text-brand-300">WhatsApp</h4>
                                <p class="mt-1 text-white font-light text-lg">(21) 99999-9999</p>
                                <p class="text-xs text-brand-500 mt-1">Seg-Sex: 9h às 18h</p>
                            </div>
                        </div>

                        <div class="flex items-start group">
                            <div class="text-brand-400 mt-1 group-hover:text-white transition">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="ml-6">
                                <h4 class="text-sm font-bold uppercase tracking-widest text-brand-300">Atelier</h4>
                                <p class="mt-1 text-white font-light text-lg">Búzios, Rio de Janeiro</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form (Direita - Claro/Clean) -->
                <div class="bg-white p-12 md:p-16">
                    @if(session('success'))
                        <div class="mb-8 bg-brand-50 border-l-2 border-brand-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-brand-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-brand-800">
                                        {{ session('success') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" class="space-y-8">
                        @csrf
                        
                        <div>
                            <label for="name" class="block text-xs font-bold uppercase tracking-widest text-brand-900 mb-2">Seu Nome</label>
                            <input type="text" name="name" id="name" autocomplete="name" required 
                                   class="block w-full border-0 border-b border-gray-200 focus:border-brand-500 focus:ring-0 px-0 py-3 text-brand-900 placeholder-gray-300 transition-colors bg-transparent"
                                   placeholder="Como podemos te chamar?">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-widest text-brand-900 mb-2">Seu Email</label>
                            <input type="email" name="email" id="email" autocomplete="email" required 
                                   class="block w-full border-0 border-b border-gray-200 focus:border-brand-500 focus:ring-0 px-0 py-3 text-brand-900 placeholder-gray-300 transition-colors bg-transparent"
                                   placeholder="nome@exemplo.com">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-bold uppercase tracking-widest text-brand-900 mb-2">Assunto</label>
                            <select id="subject" name="subject" 
                                    class="block w-full border-0 border-b border-gray-200 focus:border-brand-500 focus:ring-0 px-0 py-3 text-brand-900 bg-transparent">
                                <option>Dúvida sobre Produto</option>
                                <option>Status do Pedido</option>
                                <option>Trocas e Devoluções</option>
                                <option>Outros Assuntos</option>
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-bold uppercase tracking-widest text-brand-900 mb-2">Mensagem</label>
                            <textarea id="message" name="message" rows="4" required 
                                      class="block w-full border-0 border-b border-gray-200 focus:border-brand-500 focus:ring-0 px-0 py-3 text-brand-900 placeholder-gray-300 transition-colors bg-transparent resize-none"
                                      placeholder="Escreva sua mensagem aqui..."></textarea>
                            @error('message')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="w-full bg-brand-900 text-white uppercase tracking-widest text-xs font-bold py-5 px-8 hover:bg-brand-800 transition duration-300 shadow-lg hover:shadow-xl">
                                Enviar Mensagem
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-shop-layout>