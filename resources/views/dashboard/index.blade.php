@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 p-8" dir="rtl">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">مرحباً بك في لوحة التحكم</h1>
            <p class="text-gray-600">أهلاً بك في حسابك الشخصي</p>
        </div>

        

        <!-- Logout Button -->
        <div class="text-center">
            <form method="POST" action="{{ route('logout') }}" class="inline-block">
                @csrf
                <button type="submit" class="bg-red-500 text-white py-2 px-6 rounded-lg hover:bg-red-600 transition-colors">
                    تسجيل الخروج
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
