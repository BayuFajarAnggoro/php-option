<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />
</head>

<body class="antialiased">
    <!-- Loading Overlay -->
    <div id="page-loader"
        class="fixed inset-0 bg-white z-9999 flex items-center justify-center transition-opacity duration-500">
        <div class="text-center">
            <img src="{{ asset('assets/logo/Logo-black.svg') }}" alt="Haromain Logo"
                class="h-16 mx-auto mb-4 animate-pulse">
            <div class="flex space-x-2 justify-center">
                <div class="w-3 h-3 bg-amber-400 rounded-full animate-bounce" style="animation-delay: 0s"></div>
                <div class="w-3 h-3 bg-amber-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                <div class="w-3 h-3 bg-amber-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
            </div>
        </div>
    </div>

    <!-- Livewire Navigation Loading -->
    <div wire:loading.delay class="fixed inset-0 bg-black/30 z-9998 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 shadow-2xl">
            <div class="text-center">
                <img src="{{ asset('assets/logo/Logo-black.svg') }}" alt="Haromain Logo" class="h-12 mx-auto mb-4">
                <div class="flex space-x-2 justify-center">
                    <div class="w-3 h-3 bg-amber-400 rounded-full animate-bounce" style="animation-delay: 0s"></div>
                    <div class="w-3 h-3 bg-amber-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    <div class="w-3 h-3 bg-amber-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="w-full z-50 top-0 start-0 transition-all duration-300 {{ request()->routeIs('home') ? 'fixed bg-transparent' : 'sticky bg-white! border-b border-gray-200' }}"
        x-data="{ scrolled: false, mobileMenuOpen: false }" x-init="window.addEventListener('scroll', () => { scrolled = window.pageYOffset > 50 })"
        :class="{
            'bg-white shadow-md': scrolled || mobileMenuOpen,
            'bg-white': mobileMenuOpen
        }">
        <div class="max-w-7xl flex flex-wrap items-center justify-between mx-auto p-4">
            <a href="/" class="flex items-center space-x-3">
                <img :src="(scrolled || mobileMenuOpen || !{{ request()->routeIs('home') ? 'true' : 'false' }}) ?
                '{{ asset('assets/logo/Logo-black.svg') }}' :
                '{{ asset('assets/logo/Logo.svg') }}'"
                    alt="Haromain Logo" class="h-8 md:h-10 transition-all duration-300"
                    :class="{ 'opacity-80': mobileMenuOpen, 'opacity-100': !mobileMenuOpen }">
            </a>

            <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm rounded-lg md:hidden focus:outline-none transition-all duration-300"
                :class="mobileMenuOpen
                    ?
                    'bg-white text-gray-900 shadow-none' :
                    (((scrolled || !{{ request()->routeIs('home') ? 'true' : 'false' }})) ? 'text-gray-500' :
                        'text-white')">
                <span class="sr-only">Open main menu</span>
                <svg class="w-5 h-5 transition-all duration-300" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>

            @php
                $activeHome = request()->is('/');
                $activeKatalog = request()->is('katalog*');
                $activeGaleri = request()->is('galeri*');
                $activeHubungi = request()->is('hubungi-kami*');
                $isHome = request()->is('/');
            @endphp
            <div class="hidden md:flex md:items-center md:space-x-2">
                <a href="{{ url('/') }}" wire:navigate class="py-2 px-3 rounded transition-color"
                    :class="(scrolled || !{{ $isHome ? 'true' : 'false' }}) ?
                    '{{ $activeHome ? 'text-amber-400! hover:text-amber-400!' : 'text-gray-900! hover:text-amber-400!' }}' :
                    '{{ $activeHome ? 'text-amber-400! hover:text-amber-400!' : 'text-white! hover:text-amber-400!' }}'">
                    Beranda
                </a>
                <a href="{{ url('/katalog') }}" wire:navigate class="py-2 px-3 rounded transition-color"
                    :class="(scrolled || !{{ $isHome ? 'true' : 'false' }}) ?
                    '{{ $activeKatalog ? 'text-amber-400! hover:text-amber-400!' : 'text-gray-900! hover:text-amber-400!' }}' :
                    '{{ $activeKatalog ? 'text-amber-400! hover:text-amber-400!' : 'text-white! hover:text-amber-400!' }}'">
                    Katalog
                </a>
                <a href="{{ url('/galeri') }}" wire:navigate class="py-2 px-3 rounded transition-color"
                    :class="(scrolled || !{{ $isHome ? 'true' : 'false' }}) ?
                    '{{ $activeGaleri ? 'text-amber-400! hover:text-amber-400!' : 'text-gray-900! hover:text-amber-400!' }}' :
                    '{{ $activeGaleri ? 'text-amber-400! hover:text-amber-400!' : 'text-white! hover:text-amber-400!' }}'">
                    Galeri
                </a>
                <a href="{{ url('/hubungi-kami') }}" wire:navigate class="py-2 px-3 rounded transition-color"
                    :class="(scrolled || !{{ $isHome ? 'true' : 'false' }}) ?
                    '{{ $activeHubungi ? 'text-amber-400! hover:text-amber-400!' : 'text-gray-900! hover:text-amber-400!' }}' :
                    '{{ $activeHubungi ? 'text-amber-400! hover:text-amber-400!' : 'text-white! hover:text-amber-400!' }}'">
                    Hubungi Kami
                </a>
            </div>

            <!-- Mobile menu -->
            <div x-show="mobileMenuOpen" x-transition:enter="transition-all ease-out duration-500"
                x-transition:enter-start="opacity-0 scale-95 -translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition-all ease-in duration-100"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 -translate-y-4"
                class="absolute top-full left-0 right-0 bg-white shadow-lg md:hidden z-40"
                style="will-change: opacity, transform;">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ url('/') }}" wire:navigate
                        class="block px-3 py-2 rounded-md {{ $activeHome ? 'text-amber-400!' : 'text-gray-900!' }} hover:text-amber-400! hover:bg-gray-100 transition-all duration-200">Beranda</a>
                    <a href="{{ url('/katalog') }}" wire:navigate
                        class="block px-3 py-2 rounded-md {{ $activeKatalog ? 'text-amber-400!' : 'text-gray-900!' }} hover:text-amber-400! hover:bg-gray-100 transition-all duration-200">Katalog</a>
                    <a href="{{ url('/galeri') }}" wire:navigate
                        class="block px-3 py-2 rounded-md {{ $activeGaleri ? 'text-amber-400!' : 'text-gray-900!' }} hover:text-amber-400! hover:bg-gray-100 transition-all duration-200">Galeri</a>
                    <a href="{{ url('/hubungi-kami') }}" wire:navigate
                        class="block px-3 py-2 rounded-md {{ $activeHubungi ? 'text-amber-400!' : 'text-gray-900!' }} hover:text-amber-400! hover:bg-gray-100 transition-all duration-200">Hubungi
                        Kami</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="{{ request()->routeIs('home') ? 'z-10' : '' }}">
        {{ $slot }}
    </main>

    <!-- Floating Konsultasi Button -->
    <a href="#"
        class="fixed bottom-6 right-6 z-50 bg-amber-400 hover:bg-amber-500 text-white px-5 md:px-6 py-2.5 md:py-3 rounded-full shadow-lg flex items-center space-x-1 transition-all duration-300 hover:scale-105">
        <img src="{{ asset('assets/icon/whatsapp.svg') }}" alt="">
        <span class="font-medium text-sm md:text-base">Konsultasi</span>
    </a>

    <!-- Footer -->
    <footer class="bg-amber-800 text-white">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Company Info -->
                <div class="space-y-4">
                    <img src="{{ asset('assets/logo/Logo.svg') }}" alt="Haromain Logo" class="h-10">
                    <p class="text-sm text-gray-200 leading-relaxed">
                        Haromain adalah platform pendampingan jamaah haji dan umroh yang dikembangkan dari pengalaman
                        serta kondisi nyata di lapangan.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition mr-0!">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z" />
                                <path
                                    d="M12 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zm0 10.162a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z" />
                            </svg>
                        </a>
                        <a href="#"
                            class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center hover:bg-white/30 transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M18.384,22.779c0.322,0.228 0.737,0.285 1.107,0.145c0.37,-0.141 0.642,-0.457 0.724,-0.84c0.869,-4.084 2.977,-14.421 3.768,-18.136c0.06,-0.28 -0.04,-0.571 -0.26,-0.758c-0.22,-0.187 -0.525,-0.241 -0.797,-0.14c-4.193,1.552 -17.106,6.397 -22.384,8.35c-0.335,0.124 -0.553,0.446 -0.542,0.799c0.012,0.354 0.25,0.661 0.593,0.764c2.367,0.708 5.474,1.693 5.474,1.693c0,0 1.452,4.385 2.209,6.615c0.095,0.28 0.314,0.5 0.603,0.576c0.288,0.075 0.596,-0.004 0.811,-0.207c1.216,-1.148 3.096,-2.923 3.096,-2.923c0,0 3.572,2.619 5.598,4.062Zm-11.01,-8.677l1.679,5.538l0.373,-3.507c0,0 6.487,-5.851 10.185,-9.186c0.108,-0.098 0.123,-0.262 0.033,-0.377c-0.089,-0.115 -0.253,-0.142 -0.376,-0.064c-4.286,2.737 -11.894,7.596 -11.894,7.596Z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Kontak</h3>
                    <div class="space-y-3 text-sm text-gray-200">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>+62 82134567890</span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>mail@mail.co</span>
                        </div>
                    </div>
                </div>

                <!-- Support -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Support</h3>
                    <div class="space-y-2 text-sm text-gray-200">
                        <a href="#" class="block hover:text-amber-300 transition">Kebijakan Privasi</a>
                        <a href="#" class="block hover:text-amber-300 transition">Hak Cipta</a>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-8 border-t border-amber-700 text-center text-sm text-gray-300">
                <p>&copy; {{ date('Y') }} Haromain. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @livewireScripts
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.js"></script>

    <!-- Page Loading Script -->
    <script>
        // Initial page load
        document.addEventListener('DOMContentLoaded', function() {
            const loader = document.getElementById('page-loader');

            window.addEventListener('load', function() {
                setTimeout(function() {
                    loader.style.opacity = '0';
                    setTimeout(function() {
                        loader.style.display = 'none';
                    }, 500);
                }, 300);
            });
        });

        // Livewire navigation loading
        document.addEventListener('livewire:navigating', function() {
            // console.log('Navigation started...');
        });

        document.addEventListener('livewire:navigated', function() {
            // console.log('Navigation completed!');
            window.scrollTo(0, 0);
            // untuk inisiasi ulang flowbite js, jika menggunakan livewire navigate
            if (window.initFlowbite) {
                initFlowbite();
            }
            // Hide loader if still visible after navigation
            const loader = document.getElementById('page-loader');
            if (loader) {
                loader.style.opacity = '0';
                setTimeout(function() {
                    loader.style.display = 'none';
                }, 500);
            }
        });
    </script>
</body>

</html>
