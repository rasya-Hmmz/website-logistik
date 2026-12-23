<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/services', 'services')->name('services');
Route::view('/contact', 'contact')->name('contact');

Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.submit');

Route::get('/sitemap.xml', function () {
    return response()->view('sitemap', [
        'urls' => [
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('services'), 'priority' => '0.9'],
            ['loc' => route('tracking'), 'priority' => '0.8'],
            ['loc' => route('about'), 'priority' => '0.7'],
            ['loc' => route('contact'), 'priority' => '0.6'],
        ],
    ])->header('Content-Type', 'application/xml');
})->name('sitemap');
