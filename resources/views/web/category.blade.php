@php use Illuminate\Support\Facades\Storage; @endphp

<x-web.layouts.app :title="$category->name">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6 text-sm">
            <ol class="flex items-center gap-2 text-gray-600">
                <li><a href="{{ route('store.home') }}" class="hover:text-red-600">Home</a></li>
                <li>/</li>
                <li><a href="{{ route('store.categories') }}" class="hover:text-red-600">Categories</a></li>
                <li>/</li>
                <li class="text-gray-900 font-medium">{{ $category->name }}</li>
            </ol>
        </nav>

        <!-- Category Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $category->name }}</h1>
            <p class="text-gray-600">Showing {{ $products->total() }} {{ $products->total() == 1 ? 'product' : 'products' }} in this category</p>
        </div>

        <!-- Products Grid -->
        @if($products->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mb-8">
                @foreach($products as $p)
                    <div class="bg-white rounded-xl border hover:shadow-xl transition-all group overflow-hidden relative">
                        <a href="{{ route('store.product', $p->slug) }}">
                            <!-- Product Image -->
                            <div class="relative overflow-hidden bg-gray-100">
                                @if($p->image)
                                    <img
                                        src="{{ Storage::url($p->image) }}"
                                        alt="{{ $p->name }}"
                                        class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300"
                                    >
                                @else
                                    <div class="w-full h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                                        <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                                @if($p->price < 1000)
                                    <span class="absolute top-2 left-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">NEW</span>
                                @endif
                                
                                <!-- Hover Overlay with Cart and Buy Now -->
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-3">
                                    <!-- Add to Cart Button -->
                                    <form method="POST" action="{{ route('store.cart.add') }}" class="opacity-0 group-hover:opacity-100 transition-opacity duration-300" onclick="event.stopPropagation();">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $p->id }}">
                                        <input type="hidden" name="qty" value="1">
                                        <button type="submit" class="w-12 h-12 bg-white border-2 border-red-600 rounded-lg flex items-center justify-center hover:bg-red-50 transition-colors">
                                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                            </svg>
                                        </button>
                                    </form>
                                    
                                    <!-- Buy Now Button -->
                                    <a href="{{ route('store.product', $p->slug) }}" class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-red-500 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold text-sm whitespace-nowrap">
                                        BUY NOW
                                    </a>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-4">
                                <div class="flex items-center gap-1 mb-2">
                                    <div class="flex text-yellow-400">
                                        @for($i = 0; $i < 5; $i++)
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-xs text-gray-500 ml-1">({{ rand(10, 200) }})</span>
                                </div>
                                <div class="font-semibold text-gray-900 line-clamp-2 mb-2 group-hover:text-red-600 transition-colors">{{ $p->name }}</div>
                                <div class="flex items-center gap-2">
                                    <div class="text-lg font-bold text-gray-900">₹{{ number_format($p->price, 0) }}</div>
                                    @if($p->price > 500)
                                        <div class="text-sm text-gray-500 line-through">₹{{ number_format($p->price * 1.5, 0) }}</div>
                                        <div class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-0.5 rounded">{{ rand(20, 50) }}% OFF</div>
                                    @endif
                                </div>
                                @if($p->price > 500)
                                    <div class="mt-2 text-xs text-gray-500">Free delivery</div>
                                @else
                                    <div class="mt-2 text-xs text-gray-500">Delivery charges may apply</div>
                                @endif
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="bg-white border rounded-xl p-12 text-center">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                </svg>
                <div class="text-xl font-semibold text-gray-900 mb-2">No products found</div>
                <div class="text-gray-600 mb-6">There are no products in this category yet.</div>
                <a href="{{ route('store.home') }}" class="inline-block bg-red-500 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                    Back to Home
                </a>
            </div>
        @endif
    </div>
</x-web.layouts.app>
