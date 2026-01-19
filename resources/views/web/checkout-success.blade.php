@php use Illuminate\Support\Facades\Storage; @endphp

<x-web.layouts.app :title="'Order Confirmed'">
    <div class="max-w-4xl mx-auto px-4 py-12">
        @if(session('success'))
            <div class="mb-8 bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-lg flex items-center gap-3">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Success Icon -->
        <div class="text-center mb-8">
            <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Order Confirmed!</h1>
            <p class="text-gray-600">Thank you for your purchase. Your order has been placed successfully.</p>
        </div>

        <!-- Order Details Card -->
        <div class="bg-white border rounded-xl p-8 shadow-sm mb-8">
            <div class="flex items-center justify-between mb-6 pb-6 border-b">
                <div>
                    <div class="text-sm text-gray-500 mb-1">Order Number</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $order['order_number'] }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500 mb-1">Order Date</div>
                    <div class="font-semibold text-gray-900">{{ $order['created_at']->format('M d, Y') }}</div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Shipping Address</h3>
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="font-medium text-gray-900">
                        {{ $order['customer']['first_name'] }} {{ $order['customer']['last_name'] }}
                    </div>
                    <div class="text-gray-600 mt-1">{{ $order['shipping']['address'] }}</div>
                    <div class="text-gray-600">
                        {{ $order['shipping']['city'] }}, {{ $order['shipping']['state'] }} - {{ $order['shipping']['pincode'] }}
                    </div>
                    <div class="text-gray-600 mt-1">Phone: {{ $order['customer']['phone'] }}</div>
                    <div class="text-gray-600">Email: {{ $order['customer']['email'] }}</div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-3">Order Items</h3>
                <div class="space-y-3">
                    @foreach($order['items'] as $id => $item)
                        @php
                            $product = \App\Models\Product::find($id);
                        @endphp
                        <div class="flex gap-4 p-3 bg-gray-50 rounded-lg">
                            @if($product && $product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $item['name'] }}" class="w-16 h-16 object-cover rounded-lg">
                            @else
                                <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <div class="font-medium text-gray-900">{{ $item['name'] }}</div>
                                <div class="text-sm text-gray-500">Quantity: {{ $item['qty'] }}</div>
                            </div>
                            <div class="font-semibold text-gray-900">₹{{ number_format($item['price'] * $item['qty'], 0) }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="pt-6 border-t">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-semibold">₹{{ number_format($order['subtotal'], 0) }}</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600">Shipping</span>
                    <span class="font-semibold">
                        @if($order['shipping'] == 0)
                            <span class="text-green-600">FREE</span>
                        @else
                            ₹{{ number_format($order['shipping'], 0) }}
                        @endif
                    </span>
                </div>
                <div class="flex justify-between pt-4 border-t">
                    <span class="text-lg font-bold">Total Paid</span>
                    <span class="text-lg font-bold text-red-600">₹{{ number_format($order['total'], 0) }}</span>
                </div>
                <div class="mt-4 pt-4 border-t">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        Payment Method: 
                        <span class="font-semibold text-gray-900">
                            @if($order['payment_method'] == 'cod')
                                Cash on Delivery
                            @elseif($order['payment_method'] == 'card')
                                Credit/Debit Card
                            @else
                                UPI
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('store.home') }}" class="bg-red-500 hover:bg-red-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors text-center">
                Continue Shopping
            </a>
            <button onclick="window.print()" class="border border-gray-300 hover:bg-gray-50 text-gray-700 px-8 py-3 rounded-lg font-semibold transition-colors">
                Print Receipt
            </button>
        </div>

        <!-- Additional Info -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="text-sm text-blue-800">
                    <div class="font-semibold mb-1">What's Next?</div>
                    <p>You will receive an order confirmation email shortly. We'll notify you once your order has been shipped. For any queries, please contact our customer support.</p>
                </div>
            </div>
        </div>
    </div>
</x-web.layouts.app>
