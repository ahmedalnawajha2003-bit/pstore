<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    /**
     * Switch the application language.
     */
    public function switch(Request $request, string $locale)
    {
        // Validate the locale
        if (! in_array($locale, ['en', 'ar'])) {
            abort(400, 'Invalid locale');
        }

        // Store the locale in session
        Session::put('locale', $locale);

        // Redirect back to the previous page
        return redirect()->back();
    }
}
