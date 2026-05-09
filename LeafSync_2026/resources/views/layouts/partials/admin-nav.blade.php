<nav class="bg-green-900 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <div class="flex-shrink-0 flex items-center">
                    <span class="text-2xl font-bold tracking-wider text-white-400">LeafSync</span>
                </div>
                <div class="hidden md:ml-6 md:flex md:space-x-8">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-green-800 transition">Dashboard</a>
{{-- admin-nav.blade.php --}}

<a href="{{ route('inventory') }}" 
   class="px-3 py-2 rounded-md text-sm font-medium transition-all duration-200 
   {{ request()->routeIs('inventory') ? 'bg-green-800 text-white shadow-sm' : 'hover:bg-green-800 hover:text-white text-gray-300' }}">
   Inventory
</a> <a href="#" class="px-3 py-2 rounded-md text-sm font-medium hover:bg-green-800 transition">Reports</a>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-green-200">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm bg-green-700 hover:bg-red-600 px-3 py-1 rounded transition">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>