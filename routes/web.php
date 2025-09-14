<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BannerController;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('banner', BannerController::class);
    Route::post('banner/{banner}/toggle-status', [BannerController::class, 'toggleStatus'])->name('banner.toggle-status');
});


Route::get('/', function () {
    return view('welcome');
})->name('home');;

Route::get('/about', function () {
    return view('about.about');
})->name('about'); 

Route::get('/service', function () {
    return view('service.service');
})->name('service');

Route::get('/news', function () {
    return view('news.news');
})->name('news');

Route::get('/career', function () {
    return view('career.career');
})->name('career');

Route::get('/contact', function () {
    return view('contact.contact');
})->name('contact');


Route::get('/admin', function () {
    return view('admin.layouts.app');
});

Route::get('/admin/home', function () {
    return view('admin.home.home');
})->name('admin.home');

Route::get('/admin/about', function () {
    return view('admin.about.about');
})->name('admin.about');

