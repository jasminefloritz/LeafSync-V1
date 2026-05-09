<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - LeafSync Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head><body class="bg-gray-50 antialiased">

    <div class="min-h-screen flex flex-col">
        
        {{-- 1. TOP NAVBAR (Previously your Sidebar) --}}
        <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
            @include('layouts.partials.admin-nav')
        </nav>

        {{-- 2. BREADCRUMB / SUB-HEADER --}}
        <header class="bg-white/50 backdrop-blur-sm border-b border-gray-100 h-12 flex items-center px-8 shrink-0">
            <h1 class="text-xs font-semibold text-gray-400 uppercase tracking-widest">
                System / <span class="text-green-700 font-bold">@yield('title')</span>
            </h1>
        </header>

        {{-- 3. MAIN CONTENT AREA --}}
        <main class="p-8 flex-1">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>

        {{-- 4. FOOTER --}}
        <footer class="mt-auto">
            @include('layouts.partials.admin-footer')
        </footer>
        
    </div>

</body>
</html>