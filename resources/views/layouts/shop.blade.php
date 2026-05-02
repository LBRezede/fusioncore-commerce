<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'FusionCore Commerce') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen bg-brand-50">
        <!-- Navigation -->
        <nav class="bg-white/80 backdrop-blur-md fixed w-full z-[100] transition-all duration-300 border-b border-gray-100" id="navbar" x-data="{ mobileMenuOpen: false }">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    
                    <!-- Mobile Menu Button -->
                    <div class="flex items-center md:hidden mr-4">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-600 hover:text-brand-900 p-2 focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                            </svg>
                        </button>
                    </div>

                    <!-- Logo -->
                    <div class="flex-shrink-0 flex items-center">
                        <a href="{{ route('home') }}" class="font-serif text-2xl tracking-tight text-brand-900">
                            Fusion<span class="font-light">Core</span>
                        </a>
                    </div>

                    <!-- Desktop Menu -->
                    <div class="hidden md:flex space-x-8 items-center">
                        <a href="{{ route('home') }}" class="text-sm uppercase tracking-wider text-gray-600 hover:text-brand-900 transition">Home</a>
                        <a href="{{ route('products.index') }}" class="text-sm uppercase tracking-wider text-gray-600 hover:text-brand-900 transition">Loja</a>
                        <a href="{{ route('home') }}#collections" class="text-sm uppercase tracking-wider text-gray-600 hover:text-brand-900 transition">Coleções</a>
                        <a href="{{ route('contact.index') }}" class="text-sm uppercase tracking-wider text-gray-600 hover:text-brand-900 transition">Contato</a>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center space-x-6">
                        <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-brand-900 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                            <!-- Cart Count Placeholder -->
                            <!-- <span class="absolute -top-2 -right-2 bg-brand-900 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center">0</span> -->
                        </a>

                        @auth
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" @click.outside="open = false" class="text-gray-600 hover:text-brand-900 transition flex items-center gap-2 focus:outline-none">
                                    <span class="text-sm font-medium hidden sm:block">{{ Auth::user()->name }}</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                </button>
                                <div x-show="open" 
                                     x-transition:enter="transition ease-out duration-200"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-75"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 border border-gray-100 transform origin-top-right z-50"
                                     style="display: none;">
                                    @if(Auth::user()->is_admin ?? false) <!-- Check if admin -->
                                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Admin Dashboard</a>
                                    @endif
                                    <a href="{{ route('orders.history') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Meus Pedidos</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Sair</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-brand-900 transition">Entrar</a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="md:hidden bg-white border-t border-gray-100 absolute w-full left-0 top-20 shadow-lg"
                 style="display: none;">
                <div class="px-4 py-6 space-y-4">
                    <a href="{{ route('home') }}" class="block text-base uppercase tracking-wider text-gray-600 hover:text-brand-900 transition">Home</a>
                    <a href="{{ route('products.index') }}" class="block text-base uppercase tracking-wider text-gray-600 hover:text-brand-900 transition">Loja</a>
                    <a href="{{ route('home') }}#collections" class="block text-base uppercase tracking-wider text-gray-600 hover:text-brand-900 transition">Coleções</a>
                    <a href="{{ route('contact.index') }}" class="block text-base uppercase tracking-wider text-gray-600 hover:text-brand-900 transition">Contato</a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="pt-20">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="bg-brand-900 text-white pt-20 pb-10">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                    <div>
                        <a href="/" class="font-serif text-2xl mb-6 block">FusionCore</a>
                        <p class="text-white/60 text-sm leading-relaxed">
                            Moda atemporal inspirada na leveza e elegância de Búzios.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-serif text-lg mb-6">Navegação</h4>
                        <ul class="space-y-4 text-sm text-white/60">
                            <li><a href="#" class="hover:text-white transition">Início</a></li>
                            <li><a href="#" class="hover:text-white transition">Coleções</a></li>
                            <li><a href="#" class="hover:text-white transition">Sobre</a></li>
                            <li><a href="#" class="hover:text-white transition">Contato</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-serif text-lg mb-6">Ajuda</h4>
                        <ul class="space-y-4 text-sm text-white/60">
                            <li><a href="#" class="hover:text-white transition">Trocas e Devoluções</a></li>
                            <li><a href="#" class="hover:text-white transition">Prazos de Entrega</a></li>
                            <li><a href="#" class="hover:text-white transition">Tabela de Medidas</a></li>
                            <li><a href="#" class="hover:text-white transition">Perguntas Frequentes</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-serif text-lg mb-6">Newsletter</h4>
                        <p class="text-sm text-white/60 mb-4">Receba novidades e ofertas exclusivas.</p>
                        <form class="flex gap-2">
                            <input type="email" placeholder="Seu e-mail" class="bg-white/10 border-none text-white placeholder-white/40 text-sm rounded px-4 py-2 w-full focus:ring-1 focus:ring-white">
                            <button class="bg-white text-brand-900 px-4 py-2 rounded text-sm font-medium hover:bg-gray-100 transition">OK</button>
                        </form>
                    </div>
                </div>
                <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-white/40">
                    <p>&copy; {{ date('Y') }} FusionCore Commerce. Todos os direitos reservados.</p>
                    <div class="flex space-x-4 mt-4 md:mt-0">
                        <span>Instagram</span>
                        <span>Facebook</span>
                        <span>Pinterest</span>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
