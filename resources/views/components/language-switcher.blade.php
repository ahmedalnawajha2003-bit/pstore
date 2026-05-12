<div class="relative" x-data="{ open: false }" @click.away="open = false">
    <!-- Trigger Button -->
    <button @click="open = !open"
        class="flex items-center gap-2.5 px-3 py-2 text-gray-700 hover:bg-gray-50 rounded-md transition-all">
        <svg class="w-4 h-4 text-gray-500 transition-transform duration-200" :class="{ 'rotate-180': open }"
            fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
        <span class="text-sm font-medium text-gray-800">{{ app()->getLocale() === 'ar' ? 'Ar' : 'En' }}</span>
        <span class="text-sm text-gray-600">/ ILS</span>
        <span class="text-base">🇵🇸</span>
    </button>

    <!-- Dropdown Menu -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute left-0 rtl:left-auto rtl:right-0 top-full mt-2 bg-white rounded-3xl shadow-2xl border border-gray-100 z-50"
        style="display: none; min-width: 250px;">
        <div class="p-5 space-y-5">
            <!-- الشحن إلى -->
            <div>
                <h3 class="text-right text-base font-bold text-gray-900 mb-3">الشحن إلى</h3>
                <div class="relative">
                    <select
                        class="w-full appearance-none px-4 py-3 pr-14 border-2 border-gray-200 rounded-2xl hover:border-gray-300 focus:border-blue-500 transition-colors bg-white text-sm text-gray-800 text-right cursor-pointer focus:outline-none focus:ring-0">
                        <option value="ps" selected>دولة فلسطين</option>
                        <option value="eg">مصر</option>
                        <option value="jo">الأردن</option>
                        <option value="sa">السعودية</option>
                    </select>
                    <div class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 flex items-center gap-2">
                        <span class="text-xl">🇵🇸</span>
                    </div>
                    <div class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- اللغة -->
            <div>
                <h3 class="text-right text-base font-bold text-gray-900 mb-3">اللغة</h3>
                <div class="relative">
                    <select onchange="window.location.href = this.value"
                        class="w-full appearance-none px-4 py-3 border-2 rounded-2xl hover:border-gray-300 focus:border-blue-500 transition-colors bg-white text-sm text-gray-800 text-right cursor-pointer focus:outline-none focus:ring-0 {{ app()->getLocale() === 'ar' ? 'border-blue-400 bg-blue-50/30' : 'border-gray-200' }}">
                        <option value="{{ route('language.switch', 'ar') }}"
                            {{ app()->getLocale() === 'ar' ? 'selected' : '' }}>العربية</option>
                        <option value="{{ route('language.switch', 'en') }}"
                            {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
                    </select>
                    <div class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- العملة -->
            <div>
                <h3 class="text-right text-base font-bold text-gray-900 mb-3">العملة</h3>
                <div class="relative">
                    <select
                        class="w-full appearance-none px-4 py-3 border-2 border-gray-200 rounded-2xl hover:border-gray-300 focus:border-blue-500 transition-colors bg-white text-sm text-gray-800 text-right cursor-pointer focus:outline-none focus:ring-0">
                        <option value="ils" selected>(الشيكل الإسرائيلي) ILS</option>
                        <option value="usd">(دولار أمريكي) USD</option>
                        <option value="jod">(دينار أردني) JOD</option>
                        <option value="eur">(يورو) EUR</option>
                    </select>
                    <div class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script src="//unpkg.com/alpinejs" defer></script>
    @endpush
@endonce
