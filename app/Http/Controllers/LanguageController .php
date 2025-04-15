<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;

class LanguageController extends Controller
{
    public function translate($locale)
    {
        // Set the language
        App::setLocale($locale);

        // Get translated text
        $message = __('messages.welcome');

        return response()->json(['message' => $message]);
    }
}
