<x-web.layouts.app :title="'Categories'">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Breadcrumb -->
        <nav class="mb-6 text-sm">
            <ol class="flex items-center gap-2 text-gray-600">
                <li><a href="{{ route('store.home') }}" class="hover:text-red-600">Home</a></li>
                <li>/</li>
                <li class="text-gray-900 font-medium">Categories</li>
            </ol>
        </nav>

        <h1 class="text-3xl font-bold text-gray-900 mb-8">All Categories</h1>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($categories as $c)
                <a href="{{ route('store.category', $c->slug) }}" class="bg-white p-6 rounded-xl border-2 border-transparent hover:border-red-500 hover:shadow-lg transition-all group">
                    <div class="w-16 h-16 bg-red-50 rounded-xl flex items-center justify-center mb-4 group-hover:bg-red-100 transition-colors">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                    <div class="font-semibold text-gray-900 group-hover:text-red-600 transition-colors mb-1">{{ $c->name }}</div>
                    <div class="text-sm text-gray-500">Browse products</div>
                </a>
            @endforeach
        </div>
    </div>
</x-web.layouts.app>
