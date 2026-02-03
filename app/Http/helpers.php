<?php

use App\Models\Translation;
use Illuminate\Support\Facades\Session;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Force HTTPS redirection if the request is not secure
// if ($_SERVER['HTTPS'] != "on") {
//     $url = "https://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI']; // Construct the HTTPS URL
//     header("Location: $url"); // Redirect to the HTTPS URL
//     exit; // Terminate the script to ensure redirection
// }

// Function to handle translations for a given text
function txt($txt)
{
    $lang = getSetLanguage(); // Get the current language

    // Look for the translation in the database
    $translation = Translation::where('base', $txt)->first();

    // If no translation exists, create a new one with default values
    if ($translation === null) { // Check if $translation is null
        $new_translation = new Translation;
        $new_translation->base = $txt; // Base text
        $new_translation->lv = $txt; // Default Latvian translation
        $new_translation->ru = $txt; // Default Russian translation
        $new_translation->en = $txt; // Default English translation
        $new_translation->save(); // Save the new translation to the database
    } else {
        $txt = $translation->{$lang}; // Retrieve the translation for the current language
    }

    return $txt; // Return the translated text
}

// Function to check the current language stored in the session
function checkLanguage()
{
    if (session()->has('lang')) {
        $lang = Session::get('lang'); // Get the language from the session
    } else {
        $lang = 'lv'; // Default to Latvian if no session language is set
    }

    // Ensure the language is one of the supported options
    if ($lang == 'lv') {
        return 'lv';
    } elseif ($lang == 'ru') {
        return 'ru';
    } elseif ($lang == 'en') {
        return 'en';
    }
}

// Function to get the current language code using LaravelLocalization
function getSetLanguage()
{
    $country_code = LaravelLocalization::getCurrentLocale(); // Get the current locale (e.g., 'lv', 'ru', 'en')

    return $country_code; // Return the locale code
}
