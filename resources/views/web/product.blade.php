@php use Illuminate\Support\Facades\Storage; @endphp

<x-web.layouts.app :title="$product->name">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6 text-sm">
            <ol class="flex items-center gap-2 text-gray-600">
                <li><a href="{{ route('store.home') }}" class="hover:text-red-600">Home</a></li>
                <li>/</li>
                <li><a href="{{ route('store.categories') }}" class="hover:text-red-600">Categories</a></li>
                @if($product->category)
                    <li>/</li>
                    <li><a href="{{ route('store.category', $product->category->slug) }}" class="hover:text-red-600">{{ $product->category->name }}</a></li>
                @endif
                <li>/</li>
                <li class="text-gray-900 font-medium">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="grid md:grid-cols-2 gap-8 mb-12">
            <!-- Product Image -->
            <div class="bg-white border rounded-2xl p-6 shadow-sm">
                @if($product->image)
                    <img
                        src="{{ Storage::url($product->image) }}"
                        alt="{{ $product->name }}"
                        class="w-full aspect-square object-cover rounded-xl"
                    >
                @else
                    <div class="aspect-square bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center">
                        <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
            </div>

            <!-- Product Details -->
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                
                <!-- Rating -->
                <div class="flex items-center gap-3 mb-4">
                    <div class="flex text-yellow-400">
                        @for($i = 0; $i < 5; $i++)
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                            </svg>
                        @endfor
                    </div>
                    <span class="text-sm text-gray-600">({{ rand(50, 500) }} reviews)</span>
                    <span class="text-sm text-green-600 font-medium">In Stock</span>
                </div>

                <!-- Price -->
                <div class="mb-6">
                    <div class="flex items-baseline gap-3">
                        <div class="text-3xl font-bold text-gray-900">₹{{ number_format($product->price, 0) }}</div>
                        @if($product->price > 500)
                            <div class="text-xl text-gray-500 line-through">₹{{ number_format($product->price * 1.5, 0) }}</div>
                            <div class="text-sm font-semibold text-green-600 bg-green-50 px-3 py-1 rounded">{{ rand(20, 50) }}% OFF</div>
                        @endif
                    </div>
                    <div class="text-sm text-gray-600 mt-2">Inclusive of all taxes</div>
                </div>

                <!-- Description -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold mb-2">Description</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $product->description ?? 'No description available.' }}</p>
                </div>

                <!-- Key Features -->
                <div class="mb-6 bg-gray-50 rounded-xl p-4">
                    <h3 class="text-sm font-semibold mb-3">Key Features</h3>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Free delivery on orders above ₹500
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            7-day easy return policy
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            Secure payment options
                        </li>
                    </ul>
                </div>

                <!-- Add to Cart Form -->
                <form method="POST" action="{{ route('store.cart.add') }}" class="mb-6">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="flex gap-3">
                        <div class="flex items-center border rounded-lg overflow-hidden">
                            <button type="button" onclick="decreaseQty()" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 transition-colors">-</button>
                            <input name="qty" id="qty" type="number" min="1" value="1" class="w-20 text-center border-0 focus:ring-0 focus:outline-none">
                            <button type="button" onclick="increaseQty()" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 transition-colors">+</button>
                        </div>
                        <button type="submit" class="flex-1 bg-red-500 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Add to Cart
                        </button>
                    </div>
                </form>

                <!-- Additional Info -->
                <div class="border-t pt-6">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <div class="text-gray-500">Category</div>
                            <div class="font-medium text-gray-900">{{ $product->category->name ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <div class="text-gray-500">SKU</div>
                            <div class="font-medium text-gray-900">#{{ str_pad($product->id, 6, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function increaseQty() {
            const qtyInput = document.getElementById('qty');
            qtyInput.value = parseInt(qtyInput.value) + 1;
        }
        function decreaseQty() {
            const qtyInput = document.getElementById('qty');
            if (parseInt(qtyInput.value) > 1) {
                qtyInput.value = parseInt(qtyInput.value) - 1;
            }
        }
    </script>
</x-web.layouts.app>
