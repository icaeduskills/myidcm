<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/primary-menu', [ApiController::class, 'primaryMenu'])->name('api-primary-menu');
Route::get('/footer-menu', [ApiController::class, 'footerMenu'])->name('api-footer-menu');
Route::get('/courses', [ApiController::class, 'courses'])->name('api-courses');
Route::get('/institutes', [ApiController::class, 'institutes'])->name('api-institutes');
Route::get('/setting/{key}', [ApiController::class, 'setting'])->name('api-setting');
Route::post('/meritto-leads', [ApiController::class, 'merittoLeads'])->name('api-meritto-leads');
Route::get('/get-walkin-leads', [App\Http\Controllers\ApiController::class, 'getWalkinLeads'])->name('get-walkin-leads');

