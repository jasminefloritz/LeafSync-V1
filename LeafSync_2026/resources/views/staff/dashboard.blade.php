@extends('layouts.master')

@section('title', 'Staff Dashboard - LeafSync')

@section('content')
<div class="space-y-8">
    {{-- Status Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-600">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wider">Available Species</h3>
            <p class="text-4xl font-extrabold text-gray-800">{{ $plants->count() }}</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-500">
            <h3 class="text-gray-500 text-sm font-bold uppercase tracking-wider">Low Stock Alerts</h3>
            <p class="text-4xl font-extrabold text-red-600">{{ $lowStock->count() }}</p>
        </div>
    </div>

    {{-- Sales Transaction Module --}}
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 shadow-green-50/50">
        <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
            <span class="bg-green-100 text-green-700 p-2 rounded-lg mr-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            New Sales Transaction
        </h2>
        <form action="{{ route('sales.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Select Plant</label>
                <select name="plant_id" class="w-full rounded-lg border-gray-300 focus:ring-green-500 focus:border-green-500" required>
                    <option value="" disabled selected>Choose a plant...</option>
                    @foreach($plants as $plant)
                        <option value="{{ $plant->id }}" {{ $plant->stock <= 0 ? 'disabled' : '' }}>
                            {{ $plant->name }} (In Stock: {{ $plant->stock }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Quantity to Sell</label>
                <input type="number" name="quantity" min="1" class="w-full rounded-lg border-gray-300 focus:ring-green-500 focus:border-green-500" placeholder="0" required>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-green-700 hover:bg-green-800 text-white font-bold py-2.5 rounded-lg transition shadow-md hover:shadow-lg transform active:scale-95">
                    Complete Transaction
                </button>
            </div>
        </form>
    </div>

    {{-- Plant Quick-Reference Gallery --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">Plant Inventory Reference</h2>
            <span class="text-xs font-medium text-gray-500 italic">View only mode for Staff</span>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
@foreach($plants as $plant)
    <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-md transition duration-300">
        {{-- Image Aspect Ratio Box --}}
        <div class="aspect-square w-full relative">
            <img src="{{ asset('uploads/' . $plant->image) }}" 
                 class="absolute inset-0 w-full h-full object-cover" 
                 alt="{{ $plant->name }}">
            @if($plant->stock <= 5 && $plant->stock > 0)
                <span class="absolute top-2 right-2 bg-orange-500 text-white text-[10px] font-bold px-2 py-1 rounded-full">LOW STOCK</span>
            @elseif($plant->stock <= 0)
                <span class="absolute top-2 right-2 bg-red-600 text-white text-[10px] font-bold px-2 py-1 rounded-full">OUT OF STOCK</span>
            @endif
        </div>
        
        <div class="p-4">
            <span class="text-[10px] font-bold text-green-600 uppercase tracking-widest">{{ $plant->category }}</span>
            <h4 class="text-lg font-bold text-gray-800 truncate">{{ $plant->name }}</h4>
            <div class="flex items-center justify-between mt-2">
                {{-- Fixed Number Format below --}}
                <span class="text-green-700 font-bold">₱{{ number_format($plant->price, 2) }}</span>
                <span class="text-xs font-medium text-gray-500">Qty: {{ $plant->stock }}</span>
            </div>
        </div>
    </div>
@endforeach
        </div>
    </div>
</div>
@endsection