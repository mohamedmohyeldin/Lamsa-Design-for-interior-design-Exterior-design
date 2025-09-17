<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function () {
    //    Auth::routes();

    // Route::get('/', function () {
    //     return view('welcome');
    // })->name('home');

    //home page route
    Route::get('/', [App\Http\Controllers\Front\HomeController::class, 'index'])->name('home');

    //about page route
    Route::get('/about-us', [App\Http\Controllers\Front\AboutController::class, 'index'])->name('about-us');

    //gallery page route
    Route::get('/gallery', [App\Http\Controllers\Front\GalleryController::class, 'index'])->name('gallery');

    // project page route
    Route::get('/project/{id}', [App\Http\Controllers\Front\GalleryController::class, 'single_project'])->name('project');

    //services page route
    Route::get('/services', [App\Http\Controllers\Front\ServicesController::class, 'index'])->name('services');

    //contact us page route
    Route::get('/contact-us', [App\Http\Controllers\Front\ContactController::class, 'index'])->name('contact-us');

    //new methoud contact us  {{ $Ajax  }}route
    Route::post('/contact-post',[App\Http\Controllers\Front\ContactController::class, 'contact_post'])->name('contact_post');

    //sub services page route
    Route::get('/sub-services/{id}', [App\Http\Controllers\Front\ServicesController::class, 'subservice'])->name('sub-services');

    //route for sending email
    Route::get('/mail-template', [App\Http\Controllers\Front\EmailController::class, 'SendWelcomeEmail'])->name('mail_template');
});

Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
