<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Test Cart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
<nav class="bg-white border-b mb-6">
    <div class="container mx-auto px-4 py-4 flex justify-between">
        <a href="{{ route('products.index') }}" class="font-bold text-lg">
            Shop
        </a>

        <a href="{{ route('cart.index') }}">
            Cart ({{ $cartCount ?? 0 }})
        </a>
        @auth
            <span class="text-sm text-gray-700">
                    {{ auth()->user()->name }}
                </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="text-sm text-blue-600 hover:underline"
                >
                    Logout
                </button>
            </form>
        @else
            <a
                href="{{ route('login') }}"
                class="text-sm text-blue-600 hover:underline"
            >
                Login
            </a>
        @endauth
    </div>
</nav>

<main class="px-4">
    @yield('content')
</main>
</body>
</html>
