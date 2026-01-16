@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Edit Product</h2>
    <p class="text-gray-600">Update product information</p>
</div>

<div class="bg-white rounded-lg shadow p-6 max-w-2xl">
    <form method="POST" action="{{ route('admin.products.update', $product->id) }}">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="name">
                Product Name
            </label>
            <input 
                type="text" 
                name="name" 
                id="name"
                value="{{ old('name', $product->name) }}"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                required
            >
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="description">
                Description
            </label>
            <textarea 
                name="description" 
                id="description"
                rows="4"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
            >{{ old('description', $product->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2" for="price">
                Price ($)
            </label>
            <input 
                type="number" 
                name="price" 
                id="price"
                step="0.01"
                value="{{ old('price', $product->price) }}"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                required
            >
            @error('price')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex space-x-4">
            <button 
                type="submit"
                class="bg-blue-600 text-white py-2 px-6 rounded-lg hover:bg-blue-700 transition duration-200"
            >
                Update Product
            </button>
            <a 
                href="{{ route('admin.products.index') }}"
                class="bg-gray-500 text-white py-2 px-6 rounded-lg hover:bg-gray-600 transition duration-200"
            >
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
