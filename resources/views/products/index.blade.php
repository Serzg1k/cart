@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Products</h1>

        @if(session('success'))
            <div class="mb-4 text-green-700 border border-green-400 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="border rounded p-4 flex flex-col">
                    <div class="mb-2">
                        @if($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-500">No image</span>
                            </div>
                        @endif
                    </div>

                    <h2 class="font-semibold text-lg mb-2">
                        {{ $product->name }}
                    </h2>

                    <p class="text-sm text-gray-700 mb-2">
                        {{ Str::limit($product->description, 100) }}
                    </p>

                    <div class="text-xl font-bold mb-4">
                        {{ number_format($product->price, 2) }} ₴
                    </div>

                    <form method="POST" action="{{ route('cart.store') }}" class="mt-auto flex items-center gap-2">
                        @csrf
                        <input
                            type="hidden"
                            name="product_id"
                            value="{{ $product->id }}"
                        >
                        <input
                            type="number"
                            name="quantity"
                            min="1"
                            value="1"
                            class="w-16 border rounded px-2 py-1 text-center"
                        >
                        <button
                            type="submit"
                            class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
                        >
                            Add to cart
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>

        <div class="mt-6">
            <a href="{{ route('cart.index') }}" class="text-blue-600 hover:underline">
                Cart
            </a>
        </div>
    </div>
@endsection
