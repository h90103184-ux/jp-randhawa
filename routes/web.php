<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PropertyController;
use App\Models\Property;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [InquiryController::class, 'store'])->middleware('throttle:inquiries')->name('inquiries.store');

Route::get('/sitemap.xml', fn () => response()
    ->view('sitemap', ['properties' => Property::published()->where('is_sample', false)->with('images')->get(['id', 'slug', 'updated_at'])])
    ->header('Content-Type', 'application/xml'))->name('sitemap');
