<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// use App\Http\Controllers\ApprovalController;

// Route::post('/approval',[ApprovalController::class,'store']);
// Route::post('/approval/{id}/approve',[ApprovalController::class,'approve']);
// Route::post('/approval/{id}/reject',[ApprovalController::class,'reject']);
