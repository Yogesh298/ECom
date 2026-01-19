@php use Illuminate\Support\Facades\Storage; @endphp

<x-web.layouts.app :title="'Shopping Cart'">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Shopping Cart</h1>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-lg flex items-center gap-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @php
            $subtotal = 0;
            $totalItems = 0;
            foreach($cart as $item){ 
                $subtotal += $item['price'] * $item['qty']; 
                $totalItems += $item['qty'];
            }
            $shipping = $subtotal > 500 ? 0 : 50;
            $total = $subtotal + $shipping;
        @endphp

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Cart Items -->
            <div class="md:col-span-2 space-y-4">
                @forelse($cart as $id => $item)
                    <div class="bg-white border rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex gap-4">
                            <!-- Product Image -->
                            <div class="flex-shrink-0">
                                @php
                                    $product = \App\Models\Product::find($id);
                                @endphp
                                @if($product && $product->image)
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $item['name'] }}" class="w-24 h-24 object-cover rounded-lg">
                                @else
                                    <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <!-- Product Details -->
                            <div class="flex-1">
                                <div class="font-semibold text-gray-900 mb-1">{{ $item['name'] }}</div>
                                <div class="text-lg font-bold text-gray-900 mb-3">₹{{ number_format($item['price'], 0) }}</div>

                                <!-- Quantity Controls -->
                                <div class="flex items-center gap-4">
                                    <form method="POST" action="{{ route('store.cart.update') }}" class="flex items-center gap-2">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <div class="flex items-center border rounded-lg overflow-hidden">
                                            <button type="button" onclick="this.closest('form').querySelector('input[name=qty]').stepDown(); this.closest('form').submit();" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 transition-colors">-</button>
                                            <input name="qty" type="number" min="1" value="{{ $item['qty'] }}" class="w-16 text-center border-0 focus:ring-0 focus:outline-none" onchange="this.closest('form').submit()">
                                            <button type="button" onclick="this.closest('form').querySelector('input[name=qty]').stepUp(); this.closest('form').submit();" class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 transition-colors">+</button>
                                        </div>
                                    </form>

                                    <div class="text-sm text-gray-600">
                                        Total: <span class="font-semibold text-gray-900">₹{{ number_format($item['price'] * $item['qty'], 0) }}</span>
                                    </div>

                                    <form method="POST" action="{{ route('store.cart.remove') }}" class="ml-auto">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $id }}">
                                        <button type="submit" class="text-red-600 hover:text-red-700 font-medium text-sm flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border rounded-xl p-12 text-center">
                        <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <div class="text-xl font-semibold text-gray-900 mb-2">Your cart is empty</div>
                        <div class="text-gray-600 mb-6">Add some products to get started!</div>
                        <a href="{{ route('store.home') }}" class="inline-block bg-red-500 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">
                            Continue Shopping
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Order Summary -->
            <div class="bg-white border rounded-xl p-6 h-fit shadow-sm sticky top-24">
                <div class="text-xl font-bold mb-6">Order Summary</div>
                
                <div class="space-y-4 mb-6">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Subtotal ({{ $totalItems }} {{ $totalItems == 1 ? 'item' : 'items' }})</span>
                        <span class="font-semibold">₹{{ number_format($subtotal, 0) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Shipping</span>
                        <span class="font-semibold">
                            @if($shipping == 0)
                                <span class="text-green-600">FREE</span>
                            @else
                                ₹{{ number_format($shipping, 0) }}
                            @endif
                        </span>
                    </div>
                    @if($subtotal < 500)
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-xs text-yellow-800">
                            Add ₹{{ number_format(500 - $subtotal, 0) }} more for free shipping!
                        </div>
                    @endif
                    <div class="border-t pt-4 flex justify-between">
                        <span class="font-bold text-lg">Total</span>
                        <span class="font-bold text-lg">₹{{ number_format($total, 0) }}</span>
                    </div>
                </div>

                @if(count($cart) > 0)
                    @auth
                        <a href="{{ route('store.checkout') }}" class="block w-full bg-red-500 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors mb-3 text-center">
                            Proceed to Checkout
                        </a>
                    @else
                        <a href="{{ route('store.login', ['redirect' => 'checkout']) }}" class="block w-full bg-red-500 hover:bg-red-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors mb-3 text-center">
                            Login to Checkout
                        </a>
                        <div class="text-xs text-center text-gray-500 mb-3">
                            You need to login to proceed with checkout
                        </div>
                    @endauth
                    <a href="{{ route('store.home') }}" class="block w-full text-center border border-gray-300 hover:bg-gray-50 text-gray-700 px-6 py-3 rounded-lg font-semibold transition-colors">
                        Continue Shopping
                    </a>
                @endif

                <!-- Security Badge -->
                <div class="mt-6 pt-6 border-t flex items-center gap-2 text-xs text-gray-600">
                    <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                    </svg>
                    Secure checkout guaranteed
                </div>
            </div>
        </div>
    </div>
</x-web.layouts.app>
