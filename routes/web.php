<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.index');
})->name('home');

Route::get('/about-us', function () {
    return view('pages.about-us');
})->name('about-us');

Route::get('/our-services', function () {
    return view('pages.our-services');
})->name('our-services');

Route::get('/our-projects', function () {
    return view('pages.our-projects');
})->name('our-projects');

Route::get('/our-blogs', function () {
    return view('pages.our-blogs');
})->name('our-blogs');

Route::get('/contact-us', function () {
    return view('pages.contact-us');
})->name('contact-us');

Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy-policy');

Route::get('/terms-and-conditions', function () {
    return view('pages.terms-and-conditions');
})->name('terms-and-conditions');

Route::get('/service-details', function () {
    return view('pages.service-details');
})->name('service-details');

Route::get('/project-details', function () {
    return view('pages.project-details');
})->name('project-details');

Route::get('/blog-details', function () {
    return view('pages.blog-details');
})->name('blog-details');
