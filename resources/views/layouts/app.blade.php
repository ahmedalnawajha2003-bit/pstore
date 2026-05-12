<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PStore')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="text-2xl font-bold text-blue-600">
                <a href="{{ route('home') }}">PStore</a>
            </div>
            <ul class="flex space-x-6">
                <li><a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600">Home</a></li>
                <li><a href="{{ route('products') }}" class="text-gray-700 hover:text-blue-600">Products</a></li>
                <li><a href="{{ route('cart') }}" class="text-gray-700 hover:text-blue-600">Cart</a></li>
                <li><a href="{{ route('api-docs') }}" class="text-gray-700 hover:text-blue-600">API Docs</a></li>
            </ul>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-gray-200 mt-12">
        <div class="container mx-auto px-4 py-8 text-center">
            <p>&copy; 2024 PStore. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
