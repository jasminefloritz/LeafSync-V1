@extends('layouts.master')

@section('title', 'Edit Plant - LeafSync')

@section('content')
<div class="max-w-3xl mx-auto">
    {{-- Header with Back Link --}}
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800 mt-2">Edit: {{ $plant->name }}</h2>
    </div>

    {{-- Main Edit Form --}}
    <form action="{{ route('plants.update', $plant->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Left Side: Image Preview --}}
            <div class="space-y-4">
                <label class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Current Photo</label>
                <div class="w-full h-64 border border-gray-200 rounded-xl overflow-hidden bg-gray-50 shadow-inner">
                    <img id="preview-image" src="{{ asset('uploads/' . $plant->image) }}" class="w-full h-full object-cover">
                </div>
                <p class="text-xs text-gray-500 italic">Upload a new photo only if you want to change it.</p>
                <input type="file" name="image" id="image-input" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 transition">
            </div>

            {{-- Right Side: Details --}}
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Plant Name</label>
                    <input type="text" name="name" value="{{ $plant->name }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Category</label>
                    <select name="category" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                        <option value="Indoor" {{ $plant->category == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                        <option value="Outdoor" {{ $plant->category == 'Outdoor' ? 'selected' : '' }}>Outdoor</option>
                        <option value="Flowering" {{ $plant->category == 'Flowering' ? 'selected' : '' }}>Flowering</option>
                        <option value="Medicinal" {{ $plant->category == 'Medicinal' ? 'selected' : '' }}>Medicinal</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Price (₱)</label>
                        <input type="number" name="price" value="{{ $plant->price }}" step="0.01" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 uppercase tracking-wider">Stock Qty</label>
                        <input type="number" name="stock" value="{{ $plant->stock }}" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="pt-6 flex flex-col gap-3">
                    <button type="submit" class="w-full bg-green-700 hover:bg-green-800 text-white font-bold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition duration-200">
                        Save Changes
                    </button>
                    <a href="{{ route('dashboard') }}" class="w-full text-center bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-4 rounded-lg border border-gray-300 transition shadow-sm">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </form>

    {{-- Separation Line --}}
    <hr class="my-10 border-gray-200">

    {{-- Danger Zone Section --}}
    <div class="bg-red-50 p-6 rounded-2xl border border-red-100 flex flex-col md:flex-row justify-between items-center shadow-sm gap-6">
        <div class="text-center md:text-left">
            <h3 class="text-red-800 font-bold text-lg">Warning!!!</h3>
            <p class="text-red-600 text-sm">Deleting this plant is permanent and cannot be undone.</p>
        </div>
        
        <form action="{{ route('plants.destroy', $plant->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this plant?');" class="w-full md:w-auto">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full md:w-48 bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-xl font-bold transition shadow-md hover:shadow-lg">
                Delete
            </button>
        </form>
    </div>
</div>

<script>
    // Live Image Preview Script
    document.getElementById('image-input').onchange = evt => {
        const [file] = document.getElementById('image-input').files
        if (file) {
            document.getElementById('preview-image').src = URL.createObjectURL(file)
        }
    }
</script>
@endsection