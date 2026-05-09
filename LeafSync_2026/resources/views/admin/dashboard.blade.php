@extends('layouts.master')

@section('title', 'Admin Dashboard - LeafSync')

@section('content')

{{-- Success Message Notification --}}
@if(session('success'))
    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg shadow-sm flex justify-between items-center animate-fade-in">
        <span class="font-medium">Success: {{ session('success') }}</span>
        <button onclick="this.parentElement.remove()" class="text-green-900 font-bold hover:text-black transition">&times;</button>
    </div>
@endif

<div class="space-y-8">
    
    {{-- 1. Top Statistics Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Total Species --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-600 hover:shadow-md transition-shadow">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wider">Total Plants</h3>
            <p class="text-4xl font-extrabold text-gray-800">{{ $plants->count() }}</p>
        </div>

        {{-- Inventory Volume --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500 hover:shadow-md transition-shadow">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wider">Total Stock Units</h3>
            <p class="text-4xl font-extrabold text-gray-800">{{ $plants->sum('stock') }}</p>
        </div>

        {{-- Critical Alerts --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-500 hover:shadow-md transition-shadow">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wider">Low Stock Alerts</h3>
            @if($lowStock->count() > 0)
                <p class="text-4xl font-extrabold text-red-600">{{ $lowStock->count() }}</p>
                <ul class="mt-2 text-xs text-red-500 font-medium">
                    @foreach($lowStock->take(3) as $low)
                        <li>• {{ $low->name }} ({{ $low->stock }} left)</li>
                    @endforeach
                </ul>
            @else
                <p class="text-4xl font-extrabold text-gray-300">0</p>
                <p class="text-xs text-gray-400 mt-2 italic">All stock levels healthy!</p>
            @endif
        </div>
    </div>

    {{-- 2. Recent Inventory Header (No Search Bar) --}}
    <div class="flex justify-between items-end px-2">
        <div>
            <h2 class="text-2xl font-bold text-green-900 leading-tight">Recent Inventory</h2>
            <p class="text-sm text-gray-500">Quick view of your latest additions</p>
        </div>
        <div class="flex gap-3">
            <a href="/add-plant" class="bg-green-800 hover:bg-black text-white px-5 py-2 rounded-lg font-bold shadow-md transition text-sm">
                + Add Plant
            </a>
        </div>
    </div>

    {{-- 3. Plant Inventory Preview --}}
    <div>
        @if($plants->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                {{-- Showing only the latest 4 for the dashboard preview --}}
                @foreach($plants->take(4) as $plant)
                    <a href="{{ route('plants.edit', $plant->id) }}" class="block group">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
                            <div class="relative h-48 w-full overflow-hidden">
                                <img src="{{ $plant->image ? asset('uploads/' . $plant->image) : 'https://images.unsplash.com/photo-1545239351-ef35f43d514b?q=80&w=500' }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                <div class="absolute top-3 right-3">
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-green-700 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full shadow-sm">
                                        {{ $plant->category }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-5">
                                <h4 class="text-lg font-bold text-gray-800 truncate">{{ $plant->name }}</h4>
                                
                                <div class="flex justify-between items-center mt-4 pt-4 border-t border-gray-100">
                                    <div class="flex flex-col">
                                        <span class="text-[10px] text-gray-400 uppercase font-bold tracking-tighter">Stock</span>
                                        <span class="text-sm font-bold {{ $plant->stock <= 5 ? 'text-red-600' : 'text-gray-700' }}">
                                            {{ $plant->stock }} pcs
                                        </span>
                                    </div>
                                    <div class="flex flex-col items-end">
                                        <span class="text-[10px] text-gray-400 uppercase font-bold tracking-tighter">Price</span>
                                        <span class="text-green-700 font-extrabold text-base">₱{{ number_format($plant->price, 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white p-12 text-center rounded-3xl border-2 border-dashed border-gray-200">
                <p class="text-gray-500">No plants added yet.</p>
                <a href="/add-plant" class="text-green-700 font-bold hover:underline">Click here to start.</a>
            </div>
        @endif
    </div>
</div>

@endsection