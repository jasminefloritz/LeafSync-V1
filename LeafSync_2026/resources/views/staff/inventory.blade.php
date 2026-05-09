@extends('layouts.master')

@section('title', 'Staff Inventory - LeafSync')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-green-900">Plant Inventory</h1>
        <p class="text-gray-500 font-medium italic">Employee Access</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($plants as $plant)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow duration-300">
                <div class="relative h-48 w-full bg-gray-200">
                    <img src="{{ asset('uploads/' . $plant->image) }}" class="w-full h-full object-cover" alt="{{ $plant->name }}">
                    <span class="absolute top-2 right-2 bg-white/90 px-3 py-1 rounded-full text-[10px] font-bold text-green-700 uppercase">
                        {{ $plant->category }}
                    </span>
                </div>
                <div class="p-4">
                    <h4 class="font-bold text-gray-800 text-lg truncate">{{ $plant->name }}</h4>
                    
                    <div class="flex justify-between items-center mt-4">
                        <div class="flex flex-col">
                            <span class="text-[9px] uppercase font-bold text-gray-400">In Stock</span>
                            <span class="font-bold {{ $plant->stock <= 5 ? 'text-red-600' : 'text-gray-700' }}">
                                {{ $plant->stock }} pcs
                            </span>
                        </div>
                        
                        {{-- New Styled Button --}}
                        <a href="{{ route('plants.edit', $plant->id) }}" 
                           class="inline-flex items-center px-4 py-2 bg-green-700 hover:bg-green-800 text-white text-xs font-bold rounded-full transition duration-200 shadow-sm hover:shadow active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
                            </svg>
                            Update
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection