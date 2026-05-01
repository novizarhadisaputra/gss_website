<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Artisan;

Route::get('/', LandingController::class)->name('home');

Route::get('/fresh-install', function () {
    Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
    return response()->json(['status' => 200, 'message' => 'fresh install successfully']);
})->name('fresh-install');

Route::get('/run-seeders', function () {
    Artisan::call('db:seed', ['--force' => true]);
    return response()->json(['status' => 200, 'message' => 'seeders executed successfully']);
})->name('run-seeders');

Route::get('/generate-link', function () {
    Artisan::call('storage:link');
    return response()->json(['status' => 200, 'message' => 'storage link generated successfully']);
})->name('generate-link');

Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
