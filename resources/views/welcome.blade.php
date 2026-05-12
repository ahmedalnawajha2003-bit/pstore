@extends('layouts.app')

@section('title', __('messages.welcome'))

@section('content')
    <div class="flex items-center justify-center min-h-[70vh] px-4">
        <div class="text-center max-w-3xl">
            <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 mb-6 leading-tight">
                {{ __('messages.welcome') }}
            </h1>

            <div class="inline-flex items-center gap-2 px-6 py-3 bg-gray-100 rounded-xl text-sm text-gray-600">
                <span class="font-semibold">
                    {{ app()->getLocale() === 'ar' ? '🇸🇦 العربية' : '🇬🇧 English' }}
                </span>
                <span class="text-gray-400">•</span>
                <span>{{ app()->getLocale() === 'ar' ? 'RTL' : 'LTR' }}</span>
            </div>
        </div>
    </div>
@endsection
