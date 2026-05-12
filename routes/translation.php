<?php

use Illuminate\Support\Facades\Route;

Route::get('translations', function () {
    return response()->json(trans('messages'));
});
