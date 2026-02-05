<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LicenseController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');

    // Company resource routes
    Route::resource('companies', CompanyController::class);

    // License nested resource routes
    Route::resource('companies.licenses', LicenseController::class)->except(['index']);

    // Employee nested resource routes
    Route::resource('companies.employees', EmployeeController::class)->except(['index']);

    // Document nested resource routes
    Route::resource('companies.documents', DocumentController::class)->except(['index']);
    Route::get('companies/{company}/documents/{document}/download', [DocumentController::class, 'download'])
        ->name('companies.documents.download');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
