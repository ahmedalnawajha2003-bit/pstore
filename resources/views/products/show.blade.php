@extends('base')

@section('title', 'Products List')

@section('content')
    <div class="container mx-auto py-8 px-4">
        <h1 class="text-3xl font-bold text-center mb-8 text-blue-600">
            @isset($category)
                Products in {{ $category->name }}
            @else
                List of Products
            @endisset
        </h1>

        <!-- Filtre by category -->
        <div class="mb-8 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Filter by Category</h2>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('products.index') }}" 
                   class="px-4 py-2 rounded-full {{ !request('category_id') || request('category_id') == 'all' ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    All Categories
                </a>
                
                @foreach($categories as $cat)
                    <a href="{{ route('products.index', ['category_id' => $cat->id]) }}" 
                       class="px-4 py-2 rounded-full {{ request('category_id') == $cat->id ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Grid of products -->
        @if($products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                        @if($product->category)
                            <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full mb-2">
                                {{ $product->category->name }}
                            </span>
                        @endif
                        
                        <h2 class="text-xl font-semibold mb-2 text-gray-800">{{ $product->name }}</h2>
                        <p class="text-gray-600 mb-4 line-clamp-2">{{ $product->description }}</p>
                        
                        @if($product->stock <= 0)
                            <span class="inline-block bg-red-100 text-red-800 text-xs px-2 py-1 rounded mb-3">
                                Out of Stock
                            </span>
                        @else
                            <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded mb-3">
                                In Stock: {{ $product->stock }}
                            </span>
                        @endif
                        
                        <div class="flex justify-between items-center mt-4">
                            <span class="text-2xl font-bold text-green-600">{{ number_format($product->price, 2) }} €</span>
                            <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded transition-colors {{ $product->stock <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}"
                                    {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                {{ $product->stock <= 0 ? 'Out of Stock' : 'Buy' }}
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <!-- no product message -->
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mt-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            No products found for the selected category. Please try another category.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('styles')
<style>
    .line-clamp-2 {
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    /*to add to app.css*/

    /* Style pour la pagination Tailwind */
.pagination {
    @apply flex justify-center items-center space-x-2;
}

.pagination .page-item {
    @apply inline-block;
}

.pagination .page-link {
    @apply px-4 py-2 border rounded-lg hover:bg-blue-500 hover:text-white hover:border-blue-500 transition-colors;
}

.pagination .active .page-link {
    @apply bg-blue-500 text-white border-blue-500;
}

.pagination .disabled .page-link {
    @apply opacity-50 cursor-not-allowed hover:bg-transparent hover:text-gray-500 hover:border-gray-300;
}
</style>
@endpush