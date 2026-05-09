@extends('layouts.master')

@section('title', 'Plant Inventory - LeafSync')

@section('content')
<div class="space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-bold text-green-900">Full Inventory</h1>
            <p class="text-gray-500">View and manage all plant species in the nursery.</p>
        </div>
        <a href="/add-plant" class="bg-green-800 hover:bg-black text-white px-6 py-3 rounded-lg font-bold shadow-md transition whitespace-nowrap">
            + Add New Plant
        </a>
    </div>

    {{-- Search & Filter Bar (Reusable from Dashboard) --}}
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
        <form action="{{ route('inventory') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="Search by name..." 
                    class="w-full pl-4 pr-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-green-500">
            </div>

            <select name="category" onchange="this.form.submit()" 
                class="sm:w-48 py-2.5 text-sm border-gray-300 rounded-lg focus:ring-green-500">
                <option value="">All Classifications</option>
                <option value="Indoor" {{ request('category') == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                <option value="Outdoor" {{ request('category') == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                <option value="Flowering" {{ request('category') == 'Flowering' ? 'selected' : '' }}>Flowering</option>
                <option value="Medicinal" {{ request('category') == 'Medicinal' ? 'selected' : '' }}>Medicinal</option>
            </select>

            <button type="submit" class="bg-green-700 text-white px-8 py-2.5 rounded-lg font-bold hover:bg-green-800 transition">
                Filter
            </button>
        </form>
    </div>

    {{-- The Gallery --}}
    @if($plants->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6">
@foreach($plants as $plant)
    <a href="{{ route('plants.edit', $plant->id) }}" class="group">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
            {{-- Image Section --}}
            <div class="relative h-40 w-full overflow-hidden">
                <img src="{{ $plant->image ? asset('uploads/' . $plant->image) : 'https://images.unsplash.com/photo-1545239351-ef35f43d514b?q=80&w=500' }}" 
                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                
                {{-- Floating Tag Design (Keep this one) --}}
                <div class="absolute top-3 right-3">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-green-700 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full shadow-sm">
                        {{ $plant->category }}
                    </span>
                </div>
            </div>

            <div class="p-4">
                {{-- THE EXTRA TAG WAS REMOVED FROM HERE --}}
                
                <h4 class="font-bold text-gray-800 truncate text-lg">{{ $plant->name }}</h4>
                
                <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-50">
                    <div class="flex flex-col">
                        <span class="text-[9px] text-gray-400 uppercase font-bold tracking-tighter">Stock</span>
                        <span class="text-sm font-bold {{ $plant->stock <= 5 ? 'text-red-600' : 'text-gray-700' }}">
                            {{ $plant->stock }} pcs
                        </span>
                    </div>
                    <div class="flex flex-col items-end">
                        <span class="text-[9px] text-gray-400 uppercase font-bold tracking-tighter">Price</span>
                        <span class="text-green-700 font-extrabold">₱{{ number_format($plant->price, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </a>
@endforeach
        </div>
    @else
        <div class="bg-white p-20 text-center rounded-2xl border-2 border-dashed border-gray-200 text-gray-400">
            No plants found.
        </div>
    @endif
</div>
@endsection