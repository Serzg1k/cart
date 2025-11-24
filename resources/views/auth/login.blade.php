@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-8 max-w-md">
        <h1 class="text-2xl font-bold mb-6">Login</h1>

        @if ($errors->any())
            <div class="mb-4 border border-red-400 text-red-700 px-4 py-2 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium mb-1">
                    Email
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full border rounded px-3 py-2"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">
                    Пароль
                </label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    class="w-full border rounded px-3 py-2"
                >
            </div>

            <div class="flex items-center">
                <input
                    id="remember"
                    type="checkbox"
                    name="remember"
                    class="mr-2"
                >
                <label for="remember" class="text-sm">
                    remember
                </label>
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700"
                >
                    Login
                </button>
            </div>
        </form>

        <div class="mt-4 text-sm text-gray-600">
            Test user: <br>
            Email: <code>test@example.com</code><br>
            Password: <code>password</code>
        </div>
    </div>
@endsection
