<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} Admin</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="min-h-screen lg:flex">
            <!-- Sidebar -->
            @include('layouts.admin-navigation')

            <!-- Page Content -->
            <main class="flex-1 lg:ml-64">
                 <!-- Top bar (Mobile only) -->
                 <div class="lg:hidden bg-white border-b border-gray-200 p-4 flex justify-between items-center">
                     <span class="font-bold text-lg">Admin</span>
                     <button @click="open = !open" class="text-gray-500">
                         <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                     </button>
                 </div>

                <!-- Content -->
                <div class="py-6 px-4 sm:px-6 lg:px-8">
                    @if (isset($header))
                        <header class="mb-8">
                            <h2 class="text-2xl font-bold text-gray-900">
                                {{ $header }}
                            </h2>
                        </header>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
