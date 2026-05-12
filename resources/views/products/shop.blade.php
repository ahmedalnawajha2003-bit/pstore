<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>PSTORE</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-gray-50">

    <!-- Header  -->
    <header class="bg-white shadow-sm p-4 mb-6">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold text-red-800">AREISTO STORE</h1>
            <div class="space-x-4 space-x-reverse">
                <i class="fa fa-search text-gray-500"></i>
                <i class="fa fa-shopping-cart text-gray-500"></i>
                <i class="fa fa-user text-gray-500"></i>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-4">
        <h2 class="text-xl mb-6 font-semibold">
            نتائج البحث
            @if (request('category_id'))
                لـ <span class="text-red-700">"{{ $categories->find(request('category_id'))->name }}"</span>
            @endif
        </h2>
        <!-- الفلترة -->
        <div class="flex flex-wrap gap-2 mb-8 justify-center">
            <a href="{{ route('products.index') }}"
                class="px-4 py-2 rounded-full border {{ !request('category_id') ? 'bg-red-800 text-white' : 'bg-white text-gray-700' }}">
                الكل
            </a>

            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['category_id' => $category->id]) }}"
                    class="px-4 py-2 rounded-full border {{ request('category_id') == $category->id ? 'bg-red-800 text-white' : 'bg-white text-gray-700' }} hover:bg-gray-100 transition">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
        <!-- المنتجات -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach ($products as $product)
                <div
                    class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 relative">
                    <!-- أيقونة المفضلة -->
                    <button class="absolute top-3 right-3 text-gray-400 hover:text-red-500">
                        <i class="fa-regular fa-heart"></i>
                    </button>

                    <!-- صورة المنتج -->
                    <div class="bg-gray-100 h-48 flex items-center justify-center p-4">
                        <img src="https://picsum.photos/seed/{{ $product->id }}/400/400" alt="{{ $product->name }}"
                            class="object-contain h-full w-full">
                    </div>

                    <!-- تفاصيل المنتج -->
                    <div class="p-4 text-center">
                        <h3 class="text-gray-700 font-medium mb-2">{{ $product->name }}</h3>
                        <div class="flex justify-center text-yellow-400 text-xs mb-2">
                            <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                class="fa fa-star"></i><i class="fa fa-star"></i>
                        </div>
                        <p class="text-red-700 font-bold mb-4">₪ {{ $product->price }}</p>

                        <button
                            class="w-full border border-gray-300 py-2 rounded-md hover:bg-gray-50 flex items-center justify-center gap-2 text-sm">
                            <i class="fa fa-shopping-basket"></i>
                            إضافة إلى السلة
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- روابط الترقيم (Pagination) -->
        <div class="mt-12 mb-12 flex justify-center">
            {{ $products->links() }}
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-red-900 text-white p-12 mt-auto">
        <div class="container mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-right">
            <div>
                <h4 class="font-bold mb-4">تحتاج مساعدة؟</h4>
                <p class="text-sm opacity-75">مركز المساعدة</p>
                <p class="text-sm opacity-75">تواصل معنا</p>
            </div>
            <div>
                <h4 class="font-bold mb-4">سياستنا؟</h4>
                <p class="text-sm opacity-75">سياسة الشحن</p>
                <p class="text-sm opacity-75">سياسة الاستبدال</p>
            </div>
            <div>
                <h4 class="font-bold mb-4">تابعونا على</h4>
                <div class="flex justify-center md:justify-start gap-4">
                    <i class="fab fa-facebook"></i>
                    <i class="fab fa-instagram"></i>
                </div>
            </div>
        </div>
    </footer>
</body>

</html>
