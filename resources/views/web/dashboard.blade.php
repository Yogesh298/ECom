<x-web.layouts.app :title="'Dashboard'">
    <h1 class="text-2xl font-bold">Dashboard</h1>
    <p class="mt-2 text-gray-600">You are logged in.</p>

    <div class="mt-6 bg-white border rounded-2xl p-6">
        <div class="text-sm text-gray-500">Account</div>
        <div class="mt-2 font-semibold">{{ auth()->user()->name }}</div>
        <div class="text-sm text-gray-500">{{ auth()->user()->email }}</div>

        <form method="POST" action="{{ route('logout') }}" class="mt-6">
            @csrf
            <button class="px-4 py-2 rounded-xl bg-gray-900 text-white font-semibold">
                Logout
            </button>
        </form>
    </div>
</x-web.layouts.app>
