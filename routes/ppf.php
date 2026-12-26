<?php

use App\Http\Controllers\PpfEnquiryController;
use Illuminate\Support\Facades\Route;

Route::view('/paint-protection-film', 'landing-pages.paint-protection-film.index')
    ->defaults('_seo', ['public' => false, 'sitemap' => false])
    ->name('landing.ppf');
Route::view('/paint-protection-film/thank-you', 'landing-pages.paint-protection-film.thankyou')
    ->defaults('_seo', ['public' => false, 'robots' => 'noindex, nofollow', 'sitemap' => false])
    ->name('landing.ppf.thank-you');

Route::post('/paint-protection-film/enquiry', [PpfEnquiryController::class, 'store'])
    ->middleware('throttle:10,1')->name('landing.ppf.store');
