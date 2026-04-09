@extends('layouts.master')

@section('title', $product->name)

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>
            <p class="text-2xl text-blue-600 font-semibold mt-2">${{ number_format((float) $product->price, 2) }}</p>
        </div>
        <div class="text-right">
            <a href="{{ route('products.edit', $product) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 mr-2">Edit</a>
            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Delete</button>
            </form>
        </div>
    </div>

    @if($product->image)
    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover rounded-lg mb-8">
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <h3 class="text-lg font-semibold mb-4">Category</h3>
            <p class="text-xl">{{ $product->category->name ?? 'Uncategorized' }}</p>
        </div>
        <div>
            <h3 class="text-lg font-semibold mb-4">Quantity</h3>
            <p class="text-xl">{{ $product->quantity }}</p>
        </div>
    </div>

    <div class="mt-8">
        <a href="{{ route('products.index') }}" class="bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700">Back to List</a>
    </div>
</div>
@endsection

