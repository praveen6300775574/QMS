<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ApprovalController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/documents', [DocumentController::class, 'store']);
Route::get('/documents', [DocumentController::class, 'index']);
Route::get('/documents/{id}', [DocumentController::class, 'show']);
Route::put('/documents/{id}', [DocumentController::class, 'update']);
Route::get('/documents/{id}/versions', [DocumentController::class, 'versions']);
Route::post('/documents/{id}/versions/{version}', [DocumentController::class, 'updatePreversions']);



Route::post('/approval', [ApprovalController::class, 'store']);
Route::post('/approval/{id}/approve', [ApprovalController::class, 'approve']);
Route::post('/approval/{id}/reject', [ApprovalController::class, 'reject']);
