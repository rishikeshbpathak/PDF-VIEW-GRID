<?php

use App\Http\Controllers\PDFController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [PDFController::class, 'index']);
Route::get('/pdf-grid', [PDFController::class, 'index']);
Route::get('/Export', [PDFController::class, 'Export']);
Route::get('/Export_m', [PDFController::class, 'ExportMatch']);
Route::get('/csv', [PDFController::class, 'checkForMatchingData']);
Route::get('/export-matching-data', 'PDFController@exportMatchingDataToExcel');
