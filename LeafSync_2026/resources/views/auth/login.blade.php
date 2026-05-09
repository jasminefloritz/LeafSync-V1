<x-guest-layout>
    <div class="flex flex-col md:flex-row min-h-screen">
        
        {{-- Left Side: Image Background with Clear Overlay --}}
        <div class="hidden md:flex md:w-1/2 relative items-center justify-center p-16 overflow-hidden">
            {{-- The Background Image --}}
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/bg.jpg') }}"
                     class="w-full h-full object-cover shadow-inner" 
                     alt="Nursery Background">
                {{-- Transparent Green Tint (Reduced opacity for clarity) --}}
                <div class="absolute inset-0 bg-green-950/30"></div>
            </div>

            <div class="relative z-10 max-w-lg text-white">
                <h1 class="text-6xl font-black tracking-tighter mb-6 drop-shadow-2xl">LeafSync.</h1>
                <p class="text-2xl font-medium leading-snug drop-shadow-lg">
                    Nurturing nature with a little help from technology. Everything your plants need to thrive, in one simple space.
                </p>
                <div class="mt-12 flex items-center gap-4 opacity-90">
                    <div class="h-[1px] w-12 bg-white shadow-sm"></div>
                    <span class="text-sm font-bold uppercase tracking-widest drop-shadow-md">Manaoag Garden Center</span>
                </div>
            </div>
        </div>

        {{-- Right Side: Login Form (Green Accents) --}}
        <div class="flex-1 flex items-center justify-center p-8 bg-white">
            <div class="w-full max-w-md">
                {{-- Mobile Logo --}}
                <div class="md:hidden mb-8">
                    <h1 class="text-3xl font-bold text-green-700 uppercase tracking-tighter">LeafSync</h1>
                </div>

                <div class="mb-10">
                    <h2 class="text-4xl font-extrabold text-gray-900 tracking-tight">Welcome Back</h2>
                    <p class="text-gray-500 mt-2 font-medium">Log in to your account to get started.</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold uppercase text-gray-400 tracking-widest mb-2">User Email</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus 
                            class="w-full px-4 py-4 bg-gray-50 border-transparent focus:border-green-600 focus:bg-white focus:ring-0 rounded-2xl transition duration-200 text-gray-800 shadow-sm"
                            placeholder="staff@leafsync.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold uppercase text-gray-400 tracking-widest mb-2">Password</label>
                        <input id="password" type="password" name="password" required 
                            class="w-full px-4 py-4 bg-gray-50 border-transparent focus:border-green-600 focus:bg-white focus:ring-0 rounded-2xl transition duration-200 shadow-sm"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-green-700 focus:ring-green-600 transition">
                            <span class="ms-2 text-sm text-gray-600 font-medium">Keep me logged in</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-4 bg-green-800 hover:bg-black text-white rounded-2xl font-bold shadow-lg shadow-green-100 transition duration-300 transform active:scale-[0.98]">
                        Login
                    </button>
                </form>

                <div class="mt-8 pt-8 border-t border-gray-100 text-center">
                    <p class="text-sm text-gray-500 font-medium">
                        Need an employee account? <a href="{{ route('register') }}" class="text-green-700 font-bold hover:underline">Register here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>