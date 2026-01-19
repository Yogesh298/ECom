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
    <div class="bg-blue-600  text-white text-sm py-2">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <span>Welcome to Ecomm Store</span>
                <span class="hidden md:inline">Free Shipping on Orders Above ₹500</span>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <a href="#" class="hover:underline">Help</a>
                <span>|</span>
                <!-- <a href="{{ route('store.login') }}" class="hover:underline">Login</a> -->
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
                <div id="locationSelector" class="hidden md:flex items-center gap-2 px-3 py-2 border rounded-lg hover:bg-gray-50 cursor-pointer transition-colors">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <div>
                        <div class="text-xs text-gray-500">Delivery to</div>
                        <div id="locationDisplay" class="text-sm font-medium">Select location</div>
                    </div>
                    <!-- Loader (hidden by default) -->
                    <div id="locationLoader" class="hidden ml-2">
                        <svg class="animate-spin h-4 w-4 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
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
                        <button type="submit" class="px-6 py-2.5 bg-blue-600  text-white rounded-r-lg hover:bg-red-700 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Right Navigation -->
                <div class="flex items-center gap-4 flex-shrink-0">
                    @auth
                        <!-- User Menu -->
                        <div class="hidden md:flex items-center gap-2 px-3 py-2 hover:bg-gray-50 rounded-lg">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="text-sm font-medium">{{ Auth::user()->name }}</span>
                        </div>
                        <!-- Logout -->
                        <form method="POST" action="{{ route('store.logout') }}" class="hidden md:block">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-gray-600 hover:text-red-600 px-3 py-2 hover:bg-gray-50 rounded-lg">
                                Logout
                            </button>
                        </form>
                    @else
                        <!-- Login -->
                        <a href="{{ route('store.login') }}" class="hidden md:flex items-center gap-2 px-3 py-2 hover:bg-gray-50 rounded-lg">
                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="text-sm font-medium">Login</span>
                        </a>
                    @endauth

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
                            <span class="absolute -top-1 -right-1 bg-blue-600  text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">{{ $cartCount }}</span>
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

    <!-- Promotional Carousel -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div id="promoCarousel" class="relative overflow-hidden rounded-xl" style="height: 400px;">
                <div class="carousel-container flex transition-transform duration-500 ease-in-out h-full">
                    <!-- Slide 1 -->
                    <div class="carousel-slide min-w-full h-full flex items-center justify-center bg-gray-100 rounded-xl overflow-hidden">
                        <img
                            src="{{ asset('storage/img/slider1.webp') }}"
                            alt="Promotional Banner 1"
                            class="w-full h-full object-cover"
                        >
                    </div>
                    
                    <!-- Slide 2 -->
                    <div class="carousel-slide min-w-full h-full flex items-center justify-center bg-gray-100 rounded-xl overflow-hidden">
                        <img
                            src="{{ asset('storage/img/slider2.jpg') }}"
                            alt="Promotional Banner 2"
                            class="w-full h-full object-cover"
                        >
                    </div>
                    
                    <!-- Slide 3 -->
                    <div class="carousel-slide min-w-full h-full flex items-center justify-center bg-gray-100 rounded-xl overflow-hidden">
                        <img
                            src="{{ asset('storage/img/slider3.jpg') }}"
                            alt="Promotional Banner 3"
                            class="w-full h-full object-cover"
                        >
                    </div>
                </div>
                
                <!-- Navigation Arrows -->
                <button id="prevBtn" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-gray-800 p-2 rounded-full shadow-lg transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button id="nextBtn" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white text-gray-800 p-2 rounded-full shadow-lg transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
                
                <!-- Dots Indicator -->
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                    <button class="carousel-dot w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-colors active" data-slide="0"></button>
                    <button class="carousel-dot w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-colors" data-slide="1"></button>
                    <button class="carousel-dot w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-colors" data-slide="2"></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Location Modal -->
    <div id="locationModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6 relative animate-fade-in">
            <!-- Close Button -->
            <button id="closeLocationModal" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- Modal Header -->
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Pincode Unlocks Deals & Delivery</h2>
                <p class="text-gray-600">Enter pincode to check delivery information</p>
            </div>

            <!-- Pincode Input Form -->
            <form id="locationForm" class="space-y-4">
                <div class="relative">
                    <div class="absolute left-4 top-1/2 -translate-y-1/2">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <input 
                        type="text" 
                        id="pincodeInput" 
                        name="pincode"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        placeholder="Enter your pincode" 
                        class="w-full pl-12 pr-24 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"
                        required
                    >
                    <button 
                        type="submit" 
                        id="updateLocationBtn"
                        class="absolute right-2 top-1/2 -translate-y-1/2 bg-blue-600  hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition-colors"
                    >
                        UPDATE
                    </button>
                </div>

                <!-- Use Current Location -->
                <button 
                    type="button" 
                    id="useCurrentLocationBtn"
                    class="w-full flex items-center justify-center gap-2 text-blue-600 hover:text-blue-700 font-medium py-2 transition-colors"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Use my current location
                </button>

                <!-- Error/Success Message -->
                <div id="locationMessage" class="hidden text-sm text-center rounded-lg p-3"></div>
            </form>

            <!-- Popular Cities -->
            <div class="mt-6 pt-6 border-t">
                <p class="text-sm text-gray-600 mb-3">Popular Cities:</p>
                <div class="flex flex-wrap gap-2">
                    <button type="button" class="city-btn px-4 py-2 bg-gray-100 hover:bg-red-50 text-gray-700 hover:text-red-600 rounded-lg text-sm font-medium transition-colors" data-pincode="110001" data-city="New Delhi">New Delhi</button>
                    <button type="button" class="city-btn px-4 py-2 bg-gray-100 hover:bg-red-50 text-gray-700 hover:text-red-600 rounded-lg text-sm font-medium transition-colors" data-pincode="400001" data-city="Mumbai">Mumbai</button>
                    <button type="button" class="city-btn px-4 py-2 bg-gray-100 hover:bg-red-50 text-gray-700 hover:text-red-600 rounded-lg text-sm font-medium transition-colors" data-pincode="560001" data-city="Bangalore">Bangalore</button>
                    <button type="button" class="city-btn px-4 py-2 bg-gray-100 hover:bg-red-50 text-gray-700 hover:text-red-600 rounded-lg text-sm font-medium transition-colors" data-pincode="700001" data-city="Kolkata">Kolkata</button>
                    <button type="button" class="city-btn px-4 py-2 bg-gray-100 hover:bg-red-50 text-gray-700 hover:text-red-600 rounded-lg text-sm font-medium transition-colors" data-pincode="600001" data-city="Chennai">Chennai</button>
                </div>
            </div>
        </div>
    </div>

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
        .carousel-dot.active {
            background-color: white;
            width: 8px;
            height: 8px;
        }
        #promoCarousel {
            height: 400px;
        }
        @media (min-width: 768px) {
            #promoCarousel {
                height: 500px;
            }
        }
        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        .animate-fade-in {
            animation: fade-in 0.2s ease-out;
        }
    </style>

    <script>
        // Carousel functionality
        document.addEventListener('DOMContentLoaded', function() {
            const carousel = document.getElementById('promoCarousel');
            if (!carousel) return;
            
            const container = carousel.querySelector('.carousel-container');
            const slides = carousel.querySelectorAll('.carousel-slide');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const dots = carousel.querySelectorAll('.carousel-dot');
            
            let currentSlide = 0;
            const totalSlides = slides.length;
            
            function updateCarousel() {
                container.style.transform = `translateX(-${currentSlide * 100}%)`;
                
                // Update dots
                dots.forEach((dot, index) => {
                    if (index === currentSlide) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });
            }
            
            function nextSlide() {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateCarousel();
            }
            
            function prevSlide() {
                currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                updateCarousel();
            }
            
            // Button events
            if (nextBtn) nextBtn.addEventListener('click', nextSlide);
            if (prevBtn) prevBtn.addEventListener('click', prevSlide);
            
            // Dot events
            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    currentSlide = index;
                    updateCarousel();
                });
            });
            
            // Auto-play carousel
            setInterval(nextSlide, 5000);
        });

        // Location Selector Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const locationSelector = document.getElementById('locationSelector');
            const locationModal = document.getElementById('locationModal');
            const closeLocationModal = document.getElementById('closeLocationModal');
            const locationForm = document.getElementById('locationForm');
            const pincodeInput = document.getElementById('pincodeInput');
            const useCurrentLocationBtn = document.getElementById('useCurrentLocationBtn');
            const locationDisplay = document.getElementById('locationDisplay');
            const locationLoader = document.getElementById('locationLoader');
            const locationMessage = document.getElementById('locationMessage');
            const cityButtons = document.querySelectorAll('.city-btn');

            // Load saved location from localStorage
            const savedLocation = localStorage.getItem('selectedLocation');
            if (savedLocation) {
                const location = JSON.parse(savedLocation);
                locationDisplay.textContent = location.city || location.pincode;
            }

            // Open modal when location selector is clicked
            if (locationSelector) {
                locationSelector.addEventListener('click', function() {
                    locationModal.classList.remove('hidden');
                    pincodeInput.focus();
                });
            }

            // Close modal
            function closeModal() {
                locationModal.classList.add('hidden');
                locationMessage.classList.add('hidden');
                pincodeInput.value = '';
            }

            if (closeLocationModal) {
                closeLocationModal.addEventListener('click', closeModal);
            }

            // Close modal when clicking outside
            locationModal.addEventListener('click', function(e) {
                if (e.target === locationModal) {
                    closeModal();
                }
            });

            // Show loader
            function showLoader() {
                locationLoader.classList.remove('hidden');
                locationSelector.classList.add('opacity-75');
                locationSelector.style.pointerEvents = 'none';
            }

            // Hide loader
            function hideLoader() {
                locationLoader.classList.add('hidden');
                locationSelector.classList.remove('opacity-75');
                locationSelector.style.pointerEvents = 'auto';
            }

            // Show message
            function showMessage(message, type = 'success') {
                locationMessage.textContent = message;
                locationMessage.classList.remove('hidden');
                if (type === 'error') {
                    locationMessage.className = 'text-sm text-center rounded-lg p-3 bg-red-50 text-red-800';
                } else {
                    locationMessage.className = 'text-sm text-center rounded-lg p-3 bg-green-50 text-green-800';
                }
                setTimeout(() => {
                    locationMessage.classList.add('hidden');
                }, 3000);
            }

            // Save location
            function saveLocation(pincode, city = null) {
                const location = {
                    pincode: pincode,
                    city: city || pincode,
                    timestamp: new Date().toISOString()
                };
                localStorage.setItem('selectedLocation', JSON.stringify(location));
                locationDisplay.textContent = city || pincode;
                showMessage('Location updated successfully!', 'success');
                setTimeout(closeModal, 1500);
            }

            // Validate and fetch location by pincode
            function fetchLocationByPincode(pincode) {
                if (!/^\d{6}$/.test(pincode)) {
                    showMessage('Please enter a valid 6-digit pincode', 'error');
                    return;
                }

                showLoader();
                
                // Simulate API call (replace with actual API endpoint)
                setTimeout(() => {
                    // Mock location data - replace with actual API call
                    const mockLocations = {
                        '110001': 'New Delhi',
                        '400001': 'Mumbai',
                        '560001': 'Bangalore',
                        '700001': 'Kolkata',
                        '600001': 'Chennai',
                        '380001': 'Ahmedabad',
                        '411001': 'Pune',
                        '500001': 'Hyderabad',
                    };

                    const city = mockLocations[pincode] || null;
                    
                    if (city) {
                        saveLocation(pincode, city);
                    } else {
                        // If pincode not found, still save it
                        saveLocation(pincode, `Pincode ${pincode}`);
                    }
                    
                    hideLoader();
                }, 1000);
            }

            // Handle form submission
            if (locationForm) {
                locationForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const pincode = pincodeInput.value.trim();
                    if (pincode) {
                        fetchLocationByPincode(pincode);
                    }
                });
            }

            // Use current location
            if (useCurrentLocationBtn) {
                useCurrentLocationBtn.addEventListener('click', function() {
                    if (!navigator.geolocation) {
                        showMessage('Geolocation is not supported by your browser', 'error');
                        return;
                    }

                    showLoader();
                    showMessage('Fetching your location...', 'success');

                    navigator.geolocation.getCurrentPosition(
                        function(position) {
                            // Reverse geocoding - in production, use a geocoding API
                            // For now, we'll use a mock approach
                            setTimeout(() => {
                                // Mock: Use a default pincode based on approximate location
                                // In production, use Google Maps Geocoding API or similar
                                const mockPincode = '110001';
                                const mockCity = 'New Delhi';
                                saveLocation(mockPincode, mockCity);
                                hideLoader();
                            }, 1500);
                        },
                        function(error) {
                            hideLoader();
                            showMessage('Unable to fetch your location. Please enter pincode manually.', 'error');
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 5000,
                            maximumAge: 0
                        }
                    );
                });
            }

            // Handle city button clicks
            cityButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const pincode = this.getAttribute('data-pincode');
                    const city = this.getAttribute('data-city');
                    pincodeInput.value = pincode;
                    fetchLocationByPincode(pincode);
                });
            });

            // Allow only numbers in pincode input
            if (pincodeInput) {
                pincodeInput.addEventListener('input', function(e) {
                    this.value = this.value.replace(/[^0-9]/g, '');
                });
            }
        });
    </script>
</body>
</html>
