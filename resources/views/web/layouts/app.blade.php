<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
    <!-- Top Header Bar -->
    <div class="bg-red-500 text-white text-sm py-2">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <span>Welcome to Ecomm Store</span>
                <span class="hidden md:inline">Free Shipping on Orders Above ₹500</span>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <a href="#" class="hover:underline">Help</a>
                <span>|</span>
                <a href="{{ route('login') }}" class="hover:underline">Login</a>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header class="bg-white border-b shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Logo and Search Row -->
            <div class="flex items-center gap-4 py-4">
                <!-- Logo -->
                <a href="{{ route('store.home') }}" class="flex-shrink-0">
                    <div class="text-2xl font-bold text-red-600">Ecomm</div>
                </a>

                <!-- Location Selector -->
                <div class="hidden md:flex items-center gap-2 px-3 py-2 border rounded-lg hover:bg-gray-50 cursor-pointer">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <div>
                        <div class="text-xs text-gray-500">Delivery to</div>
                        <div class="text-sm font-medium">Select location</div>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 max-w-2xl">
                    <form action="{{ route('store.categories') }}" method="GET" class="flex">
                        <input 
                            type="text" 
                            name="search"
                            placeholder="Search Product, Category, Brand..." 
                            class="flex-1 px-4 py-2.5 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent"
                        >
                        <button type="submit" class="px-6 py-2.5 bg-red-500 text-white rounded-r-lg hover:bg-red-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Right Navigation -->
                <div class="flex items-center gap-4 flex-shrink-0">
                    <!-- Login -->
                    <a href="{{ route('login') }}" class="hidden md:flex items-center gap-2 px-3 py-2 hover:bg-gray-50 rounded-lg">
                        <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span class="text-sm font-medium">Login</span>
                    </a>

                    <!-- Cart -->
                    <a href="{{ route('store.cart') }}" class="relative flex items-center gap-2 px-3 py-2 hover:bg-gray-50 rounded-lg">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span class="text-sm font-medium hidden md:inline">Cart</span>
                        @php
                            $cartCount = session('cart') ? array_sum(array_column(session('cart'), 'qty')) : 0;
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>
                </div>
            </div>

            <!-- Category Navigation Bar -->
            <div class="border-t bg-white">
                <div class="flex items-center gap-6 overflow-x-auto py-3 scrollbar-hide">
                    <a href="{{ route('store.home') }}" class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 hover:text-red-600 whitespace-nowrap">
                        <span>🏠</span>
                        <span>Home</span>
                    </a>
                    <a href="{{ route('store.categories') }}" class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 hover:text-red-600 whitespace-nowrap">
                        <span>📦</span>
                        <span>All Categories</span>
                    </a>
                    @php
                        $headerCategories = \App\Models\Category::where('is_active', true)->limit(8)->get();
                    @endphp
                    @foreach($headerCategories as $cat)
                        <a href="{{ route('store.category', $cat->slug) }}" class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 hover:text-red-600 whitespace-nowrap">
                            <span>{{ $cat->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </header>

    <main class="min-h-screen">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4">About Ecomm</h3>
                    <p class="text-gray-400 text-sm">Your trusted partner for industrial supplies and equipment.</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('store.home') }}" class="hover:text-white">Home</a></li>
                        <li><a href="{{ route('store.categories') }}" class="hover:text-white">Categories</a></li>
                        <li><a href="{{ route('store.cart') }}" class="hover:text-white">Cart</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Customer Service</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white">FAQs</a></li>
                        <li><a href="#" class="hover:text-white">Shipping Info</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-4">Connect</h3>
                    <p class="text-gray-400 text-sm mb-4">Follow us on social media</p>
                    <div class="flex gap-4">
                        <a href="#" class="text-gray-400 hover:text-white">Facebook</a>
                        <a href="#" class="text-gray-400 hover:text-white">Twitter</a>
                        <a href="#" class="text-gray-400 hover:text-white">LinkedIn</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
                © {{ date('Y') }} Ecomm Store. All rights reserved.
            </div>
        </div>
    </footer>

    <style>
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
    </style>
</body>
</html>
