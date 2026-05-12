<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;

class UserPreferences extends Controller
{
    public function toggleLanguage(string $language)
    {
        if (in_array($language, ['en', 'ar'])) {
            Session::put('locale', $language);
        }

        return redirect()->back();
    }
}
