@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Cart</h1>

        @if(session('success'))
            <div class="mb-4 text-green-700 border border-green-400 px-4 py-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($cart->items->isEmpty())
            <p>Cart is empty</p>
            <a href="{{ route('products.index') }}" class="text-blue-600 hover:underline">
                Go to catalog
            </a>
        @else
            <table class="w-full mb-4">
                <thead>
                <tr class="border-b">
                    <th class="text-left py-2">Product</th>
                    <th class="text-right py-2">Price</th>
                    <th class="text-center py-2">Count</th>
                    <th class="text-right py-2">Amount</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($cart->items as $item)
                    <tr class="border-b">
                        <td class="py-2">
                            {{ $item->product->name }}
                        </td>
                        <td class="py-2 text-right">
                            {{ number_format($item->price, 2) }} ₴
                        </td>
                        <td class="py-2 text-center">
                            <form
                                method="POST"
                                action="{{ route('cart.update', $item) }}"
                                class="inline-flex items-center gap-2"
                            >
                                @csrf
                                @method('PUT')
                                <input
                                    type="number"
                                    name="quantity"
                                    min="0"
                                    value="{{ $item->quantity }}"
                                    class="w-16 border rounded px-2 py-1 text-center"
                                >
                                <button
                                    type="submit"
                                    class="text-blue-600 hover:underline text-sm"
                                >
                                    update
                                </button>
                            </form>
                        </td>
                        <td class="py-2 text-right">
                            {{ number_format($item->quantity * $item->price, 2) }} ₴
                        </td>
                        <td class="py-2 text-right">
                            <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="text-red-600 hover:underline text-sm"
                                >
                                    remove item
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="flex justify-between items-center mb-6">
                <div class="text-xl font-bold">
                    Total: {{ number_format($cart->total, 2) }} $
                </div>

                <form method="POST" action="{{ route('cart.clear') }}">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="text-red-600 hover:underline"
                    >
                        Clear Cart
                    </button>
                </form>
            </div>

            <p class="text-gray-600">
                Checkout not implement to current version
            </p>
        @endif
    </div>
@endsection
