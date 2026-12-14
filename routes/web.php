<?php

use App\Http\Controllers\EnquiryController;
use Illuminate\Support\Facades\Route;

/*
| Department pages. Each page is a Blade view in resources/views/pages.
*/
$pages = [
    '/' => 'home',
    '/about' => 'about',
    '/academics' => 'academics',
    '/admissions' => 'admissions',
    '/research' => 'research',
    '/faculty' => 'faculty',
    '/news' => 'news',
    '/student-experience' => 'student-experience',
    '/contact' => 'contact',
];

foreach ($pages as $uri => $name) {
    Route::view($uri, "pages.{$name}")->name($name);

    // Keep the old static-site addresses (about.html, index.html, ...) working.
    $legacy = $name === 'home' ? 'index.html' : "{$name}.html";
    Route::permanentRedirect($legacy, $uri);
}

Route::post('/contact', [EnquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');
