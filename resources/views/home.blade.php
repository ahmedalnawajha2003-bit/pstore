@extends('base')

@section('content')
<div class="container mx-auto py-8">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold">Bism'ELLEH</h1>
    </div>
    <div class="mb-4 p-2 bg-gray-100">
        Current Language: {{ app()->getLocale() }}
    </div>
    <!-- Simple Menu -->
    <div class="mt-8">
        <!-- API Section -->
        <div class="mb-6">
            <h3 class="font-bold text-lg mb-2">API</h3>
            <ul class="space-y-1 ml-4">
                <li><a href="{{ route('api.products.index') }}" class="text-blue-600 hover:underline">All Products</a></li>
                {{-- @auth --}}
                <li><a href="{{ route('api.vendor.products.index') }}" class="text-blue-600 hover:underline">My Products (Vendor)</a></li>
                {{-- @endauth  --}}
            </ul>
        </div>

        <!-- Authentication Section -->
        <div class="mb-6">
            <h3 class="font-bold text-lg mb-2">Authentication</h3>
            <ul class="space-y-1 ml-4">
                @guest
                <li><a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a></li>
                <li><a href="{{ route('register') }}" class="text-blue-600 hover:underline">Register</a></li>
                @else
                <li><a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-blue-600 hover:underline">Logout</button>
                    </form>
                </li>
                @endguest
            </ul>
        </div>

        <!-- Shop Section -->
        <div class="mb-6">
            <h3 class="font-bold text-lg mb-2">Shop</h3>
            <ul class="space-y-1 ml-4">

            </ul>
        </div>

        <!-- Categories Section -->
        <div class="mb-6">
            <h3 class="font-bold text-lg mb-2">Categories</h3>
            <ul class="space-y-1 ml-4">
                @forelse($categories as $category)
                <li><a href="{{ route('categories.show', $category->slug) }}" class="text-blue-600 hover:underline">
                        {{ $category->name }}
                    </a></li>
                @empty
                <li class="text-gray-500">No categories</li>
                @endforelse
            </ul>
        </div>

        <!-- Language Section -->
        <div class="mb-6">
            <h3 class="font-bold text-lg mb-2">Language</h3>
            <ul class="space-y-1 ml-4">
                <li><a href="{{ route('language.switch', 'en') }}" class="text-blue-600 hover:underline">English</a></li>
                <li><a href="{{ route('language.switch', 'ar') }}" class="text-blue-600 hover:underline">العربية</a></li>
            </ul>
        </div>
    </div>
</div>
@endsection
