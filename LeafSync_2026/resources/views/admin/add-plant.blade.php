@extends('layouts.master')

@section('title', 'Add New Plant - LeafSync')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="text-green-700 hover:text-green-900 font-medium flex items-center">
            ← Back
        </a>
        <h2 class="text-3xl font-bold text-gray-800 mt-2">Add New Plant Species</h2>
    </div>

    <form action="{{ route('plants.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {{-- Left Side: Image Upload & Preview --}}
            <div class="space-y-4">
                <label class="block text-sm font-bold text-gray-700 uppercase">Plant Photo</label>
                <div id="image-preview-container" class="w-full h-64 border-2 border-dashed border-gray-300 rounded-xl flex items-center justify-center overflow-hidden bg-gray-50">
                    <img id="preview-image" src="#" alt="Preview" class="hidden w-full h-full object-cover">
                    <div id="placeholder-text" class="text-center p-4">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <p class="text-xs text-gray-500 mt-2">Click below to upload</p>
                    </div>
                </div>
                <input type="file" name="image" id="image-input" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100" required>
            </div>

            {{-- Right Side: Details --}}
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700 uppercase">Plant Name</label>
                    <input type="text" name="name" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" placeholder="e.g. Monstera Deliciosa" required>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 uppercase">Category</label>
                    <select name="category" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                        <option value="Indoor">Indoor</option>
                        <option value="Outdoor">Outdoor</option>
                        <option value="Flowering">Flowering</option>
                        <option value="Medicinal">Medicinal</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 uppercase">Price (₱)</label>
                        <input type="number" name="price" step="0.01" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 uppercase">Initial Stock</label>
                        <input type="number" name="stock" class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500" required>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-green-700 hover:bg-green-800 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition duration-200">
                        Add to Inventory
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Script to show the uploaded image immediately
    document.getElementById('image-input').onchange = evt => {
        const [file] = document.getElementById('image-input').files
        if (file) {
            document.getElementById('preview-image').src = URL.createObjectURL(file)
            document.getElementById('preview-image').classList.remove('hidden')
            document.getElementById('placeholder-text').classList.add('hidden')
        }
    }
</script>
@endsection