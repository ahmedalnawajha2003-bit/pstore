# Language Toggle Feature - Documentation

## Overview
This document explains the Language Toggle feature implementation in PStore, which allows users to switch between Arabic and English languages with automatic RTL/LTR layout changes.

---

## Features

✅ **Bilingual Support**: English and Arabic
✅ **Dynamic Language Switching**: Users can switch languages on-the-fly
✅ **RTL/LTR Layout**: Automatic layout direction change based on language
✅ **Session Persistence**: User's language choice is saved in session
✅ **Clean UI Component**: Dropdown language switcher with flags

---

## Architecture

### 1. Translation Files
Translation strings are stored in language-specific files:

```
lang/
├── en/
│   └── messages.php    # English translations
└── ar/
    └── messages.php    # Arabic translations
```

**Example - [lang/en/messages.php](../lang/en/messages.php):**
```php
return [
    'welcome' => 'Welcome to PStore',
    'description' => 'Your trusted online store',
    'about' => 'About Us',
    'offers' => 'Our Offers',
    'products' => 'Our Products',
    'cart' => 'Cart',
    'account' => 'Account',
    'login' => 'Login',
    'favorites' => 'Favorites',
    'search' => 'Search',
    // ... more translations
];
```

**Example - [lang/ar/messages.php](../lang/ar/messages.php):**
```php
return [
    'welcome' => 'مرحباً بك في متجر PStore',
    'description' => 'متجرك الإلكتروني الموثوق',
    'about' => 'من نحن',
    'offers' => 'عروضنا',
    'products' => 'منتجاتنا',
    'cart' => 'السلة',
    'account' => 'الحساب',
    'login' => 'تسجيل الدخول',
    'favorites' => 'المفضلة',
    'search' => 'بحث',
    // ... more translations
];
```

### 2. Middleware - SetLocale
**File:** [app/Http/Middleware/SetLocale.php](../app/Http/Middleware/SetLocale.php)

This middleware handles automatic locale detection and application:

```php
public function handle(Request $request, Closure $next): Response
{
    $locale = Session::get('locale', config('app.locale'));

    if (!in_array($locale, ['en', 'ar'])) {
        $locale = config('app.locale');
    }

    App::setLocale($locale);

    return $next($request);
}
```

**Registered in:** [bootstrap/app.php](../bootstrap/app.php#L14-L16)

### 3. Language Controller
**File:** [app/Http/Controllers/LanguageController.php](../app/Http/Controllers/LanguageController.php)

Handles language switching requests:

```php
public function switch(Request $request, string $locale)
{
    if (!in_array($locale, ['en', 'ar'])) {
        abort(400, 'Invalid locale');
    }

    Session::put('locale', $locale);

    return redirect()->back();
}
```

**Route:** [routes/web.php](../routes/web.php#L10)
```php
Route::get('/language/{locale}', [LanguageController::class, 'switch'])
    ->name('language.switch');
```

### 4. UI Component - Language Switcher
**File:** [resources/views/components/language-switcher.blade.php](../resources/views/components/language-switcher.blade.php)

A modern, interactive dropdown component built with **Alpine.js** that includes:

**Three Main Sections:**
1. **Shipping Destination (الشحن إلى)** - Select country with flag emoji (Palestine 🇵🇸, Egypt, Jordan, Saudi Arabia)
2. **Language (اللغة)** - Functional language switcher between Arabic (العربية) and English
3. **Currency (العملة)** - Currency selector (ILS, USD, JOD, EUR)

**Features:**
- **Alpine.js Powered**: Interactive dropdown with `x-data`, `x-show`, and `@click.away` directives
- **Tailwind CSS Styling**: Modern design with `rounded-3xl` dropdown, `rounded-2xl` select boxes, and `border-2` thickness
- **Smooth Animations**: Fade and scale transitions using Alpine's `x-transition` directives
- **RTL-Aware Positioning**: Automatically adjusts position for RTL/LTR layouts
- **Responsive Width**: Fixed `w-96` (384px) dropdown container with `min-width: 250px`
- **Visual Indicators**:
  - Flag emojis for countries
  - Dropdown arrow SVG icons
  - Active state highlighting (blue border for selected language)
  - Rotating chevron on trigger button

### 5. App Layout
**File:** [resources/views/layouts/app.blade.php](../resources/views/layouts/app.blade.php)

Professional header layout with:
- **Logo**: Custom logo image (70px height)
- **Navigation Links**:
  - من نحن (About Us)
  - عروضنا (Our Offers)
  - منتجاتنا (Our Products)
- **Action Icons**:
  - Search icon 🔍
  - Cart icon 🛒
  - Favorites/Wishlist icon ❤️
  - Account icon 👤
- **Login Link**: "تسجيل الدخول" / "Login" text link
- **Language Switcher**: Multi-section dropdown component
- **Dynamic HTML Attributes**: RTL/LTR support via `lang` and `dir` attributes

```blade
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
```

**Styling:**
- Sticky header with `sticky top-0 z-50`
- Tailwind CSS with hover effects and transitions
- Responsive design with `hidden md:flex` for mobile compatibility

---

## Usage Guide

### Adding New Translations

1. **Open both language files:**
   - [lang/en/messages.php](../lang/en/messages.php)
   - [lang/ar/messages.php](../lang/ar/messages.php)

2. **Add the same key to both files:**

```php
// lang/en/messages.php
'checkout' => 'Checkout',
'payment' => 'Payment',

// lang/ar/messages.php
'checkout' => 'الدفع',
'payment' => 'الدفع',
```

### Using Translations in Blade Templates

**Method 1: Helper function**
```blade
{{ __('messages.welcome') }}
```

**Method 2: Directive**
```blade
@lang('messages.welcome')
```

**Method 3: With parameters**
```blade
{{ __('messages.greeting', ['name' => 'Ahmad']) }}
```

### Using the Language Switcher Component

Simply add this to any Blade view:
```blade
<x-language-switcher />
```

It's already included in the main layout header.

### Checking Current Language

**In Blade:**
```blade
@if(app()->getLocale() === 'ar')
    {{-- Arabic-specific content --}}
@endif
```

**In Controller:**
```php
$currentLocale = app()->getLocale();
```

---

## File Structure

```
pstore/
├── app/
│   └── Http/
│       ├── Controllers/
│       │   └── LanguageController.php      # Language switching logic
│       └── Middleware/
│           └── SetLocale.php                # Locale detection middleware
├── bootstrap/
│   └── app.php                              # Middleware registration
├── lang/
│   ├── en/
│   │   └── messages.php                     # English translations
│   └── ar/
│       └── messages.php                     # Arabic translations
├── resources/
│   └── views/
│       ├── components/
│       │   └── language-switcher.blade.php  # Language toggle UI
│       ├── layouts/
│       │   └── app.blade.php                # Main layout with RTL/LTR
│       └── welcome.blade.php                # Demo page
└── routes/
    └── web.php                              # Language switch route
```

---

## How It Works

### Flow Diagram

```
User clicks language → Route: /language/{locale} → LanguageController
                                                          ↓
                                              Store locale in Session
                                                          ↓
                                              Redirect back to page
                                                          ↓
                                              SetLocale Middleware
                                                          ↓
                                              App::setLocale($locale)
                                                          ↓
                                              Page renders with new language + RTL/LTR
```

### Session Storage

The user's language preference is stored in the session:
```php
Session::put('locale', 'ar');  // Save
Session::get('locale');         // Retrieve
```

This means:
- Language persists across page views
- Resets when session expires
- No database needed for guest users

---

## RTL/LTR Implementation

### HTML Attribute
```blade
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
```

### Tailwind CSS RTL Support
Tailwind provides built-in RTL support with the `rtl:` modifier:

```blade
<!-- Positioning that adapts to RTL/LTR -->
<div class="absolute left-0 rtl:left-auto rtl:right-0">
    <!-- Content -->
</div>

<!-- Text alignment -->
<select class="text-right">
    <!-- Options -->
</select>
```

**Example from Language Switcher:**
```blade
<div class="absolute left-0 rtl:left-auto rtl:right-0 top-full mt-2">
    <!-- Dropdown appears on left for LTR, right for RTL -->
</div>
```

### Automatic Browser Behavior
When `dir="rtl"` is set:
- Text flows right-to-left
- Flexbox order reverses
- Padding/margin sides flip automatically
- Scroll bars move to left
- Tailwind's `rtl:` modifiers activate

---

## Testing

### Manual Testing Steps

1. **Start the application:**
   ```bash
   docker compose up -d
   ```

2. **Visit:** http://localhost:8080

3. **Test language switching:**
   - Click the Language button in header
   - Select Arabic (العربية)
   - Verify:
     - All text changes to Arabic
     - Layout switches to RTL
     - URL becomes: `/language/ar` then redirects back

4. **Switch back to English:**
   - Click Language button
   - Select English
   - Verify LTR layout restored

5. **Test persistence:**
   - Navigate to different pages
   - Language should remain consistent

### Expected Behavior

| Action | Expected Result |
|--------|----------------|
| Click language switcher | Dropdown menu appears |
| Select Arabic | Text → Arabic, Layout → RTL |
| Select English | Text → English, Layout → LTR |
| Reload page | Language persists from session |
| Click outside menu | Dropdown closes |

---

## Customization

### Adding More Languages

1. **Create new language directory:**
   ```bash
   mkdir lang/fr
   ```

2. **Create translation file:**
   ```bash
   cp lang/en/messages.php lang/fr/messages.php
   ```

3. **Update middleware validation:**
   ```php
   // app/Http/Middleware/SetLocale.php
   if (!in_array($locale, ['en', 'ar', 'fr'])) {
   ```

4. **Add to language switcher:**
   ```blade
   <a href="{{ route('language.switch', 'fr') }}">
       <span class="flag">🇫🇷</span>
       <span>Français</span>
   </a>
   ```

### Styling the Language Switcher

Edit [resources/views/components/language-switcher.blade.php](../resources/views/components/language-switcher.blade.php)

The component includes inline styles that can be customized or moved to a separate CSS file.

---

## Best Practices

### 1. Always Use Translation Keys
❌ **Bad:**
```blade
<h1>Welcome</h1>
```

✅ **Good:**
```blade
<h1>{{ __('messages.welcome') }}</h1>
```

### 2. Organize Translation Keys
Group related translations:
```php
// Authentication
'auth.login' => 'Login',
'auth.register' => 'Register',

// Products
'product.name' => 'Product Name',
'product.price' => 'Price',
```

### 3. Handle Pluralization
```php
// lang/en/messages.php
'items_count' => '{0} No items|{1} One item|[2,*] :count items',

// Usage
{{ trans_choice('messages.items_count', $count) }}
```

### 4. RTL-Friendly Design
- Avoid hardcoded left/right values
- Use `start`/`end` instead of `left`/`right` in CSS
- Test with actual Arabic content
- Consider text expansion (Arabic text is often longer)

---

## Troubleshooting

### Issue: Language doesn't change
**Solution:** Check if middleware is registered in [bootstrap/app.php](../bootstrap/app.php#L14-L16)

### Issue: Layout doesn't flip to RTL
**Solution:** Verify `dir` attribute in [layouts/app.blade.php](../resources/views/layouts/app.blade.php)

### Issue: Translation not found
**Solution:**
1. Check if key exists in both language files
2. Clear cache: `php artisan cache:clear`
3. Verify syntax in translation files (no trailing comma on last item)

### Issue: Language resets on page reload
**Solution:**
1. Check if sessions are configured correctly
2. Verify `.env` has `SESSION_DRIVER=database` (recommended) or `file`
3. Ensure sessions table exists:
   ```bash
   docker exec -it pstore_php php artisan migrate
   ```
4. Check session storage permissions

### Issue: Alpine.js not working (dropdown won't open)
**Solution:**
1. Verify Alpine.js is loaded: Check browser console for errors
2. Alpine.js is loaded via CDN in the component: `<script src="//unpkg.com/alpinejs" defer></script>`
3. Ensure `@stack('scripts')` is in layout before `</body>`

### Issue: Dropdown styling broken
**Solution:**
1. Rebuild Tailwind CSS assets:
   ```bash
   npm run build
   ```
2. Clear browser cache
3. Verify Tailwind config includes all Blade files in content paths

---

## Future Enhancements

### Potential Improvements

1. **Database Storage for Authenticated Users**
   - Add `locale` column to `users` table
   - Save preference permanently

2. **Browser Language Detection**
   - Auto-detect user's browser language on first visit
   - Use `Accept-Language` header

3. **URL-based Locale**
   - `/en/products` vs `/ar/products`
   - Better for SEO

4. **API Support**
   - Return translations in API responses
   - Accept locale in request headers

5. **Admin Panel**
   - Manage translations through UI
   - Export/import translation files

---

## Acceptance Criteria Status

✅ **Language switcher is visible**
The language toggle button is prominently displayed in the header navigation.

✅ **Site content changes correctly**
All translatable strings use the `__()` helper and update based on selected language.

✅ **Layout changes (RTL/LTR)**
The `dir` attribute dynamically changes on the `<html>` tag, and CSS adapts accordingly.

---

## Support

For questions or issues:
1. Check this documentation
2. Review the code comments in source files
3. Contact the Areisto Team

---

## Technologies Used

### Frontend
- **Tailwind CSS v4**: Modern utility-first CSS framework with built-in RTL support
- **Alpine.js**: Lightweight JavaScript framework for interactive components (loaded via CDN)
- **Vite**: Fast build tool for compiling assets

### Backend
- **Laravel 12**: PHP framework with built-in localization system
- **Session Storage**: Database-backed sessions for language persistence
- **Middleware**: Custom `SetLocale` middleware for automatic language detection

### Design Specifications
- **Dropdown Width**: `w-96` (384px) with `min-width: 250px`
- **Border Radius**: `rounded-3xl` for dropdown, `rounded-2xl` for select boxes
- **Border Thickness**: `border-2` for all select elements
- **Spacing**: `p-5` for container, `space-y-5` for sections
- **Transitions**: 200ms ease-out entrance, 150ms ease-in exit

---

**Last Updated:** December 20, 2025
**Version:** 1.1
**Author:** Areisto Team