@extends('layouts.master')

@section('title', 'Update Stock - LeafSync')

@section('content')
<div class="max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Update Plant: {{ $plant->name }}</h2>

    <form action="{{ route('plants.update', $plant->id) }}" method="POST" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        @csrf
        @method('PUT')

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-700 uppercase">Current Stock Level</label>
                <input type="number" name="stock" value="{{ $plant->stock }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
            </div>

            <div>
                <label class="block text-sm font-bold text-gray-700 uppercase">Current Unit Price (₱)</label>
                <input type="number" step="0.01" name="price" value="{{ $plant->price }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm">
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-md transition">
                    Apply Changes
                </button>
            </div>
        </div>
    </form>
</div>
@endsection