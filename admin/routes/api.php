<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClientVerificationController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\AdminIncidentController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\AdminDashboardController;


Route::post('/register',[AuthController::class,'register']);
Route::post('/client/login',[AuthController::class,'clientLogin']);

Route::post('/admin/login',[AuthController::class,'adminLogin']);

Route::middleware('auth:sanctum')->group(function(){
    Route::post('/logout',[AuthController::class,'logout']);
    Route::get('/user',[AuthController::class,'user']);
});


Route::middleware('auth:sanctum')->group(function(){
    Route::get('/clients',[ClientVerificationController::class,'index']);
    Route::patch('/clients/{client}',[ClientVerificationController::class,'verify']);
});


Route::get('/public/categories',[CategoryController::class,'publicIndex']);

Route::middleware('auth:sanctum')->group(function(){
    Route::get('/categories',[CategoryController::class,'adminIndex']);
    Route::post('/categories',[CategoryController::class,'store']);
    Route::get('/category/{category}',[CategoryController::class,'getById']);
    Route::patch('/categories/{category}',[CategoryController::class,'update']);
    Route::delete('/categories/{category}',[CategoryController::class,'destroy']);
    Route::patch('/categories/{category}/restore',[CategoryController::class,'restore']);
    Route::delete('/categories/{category}/force',[CategoryController::class,'forceDelete']);
});

//incident cliet
Route::middleware('auth:sanctum')->group(function(){
    Route::get('/incidents',[IncidentController::class,'index']);
    Route::post('/incidents',[IncidentController::class,'store']);
    Route::get('/incidents/{incident}',[IncidentController::class,'getById']);
    Route::patch('/incidents/{incident}',[IncidentController::class,'update']);
    Route::delete('/incidents/{incident}',[IncidentController::class,'destroy']);
    Route::patch('/incidents/{incident}/restore',[IncidentController::class,'restore']);
    Route::delete('/incidents/{incident}/force',[IncidentController::class,'forceDelete']);

    Route::get('/incidents/export-pdf',[IncidentController::class, 'exportPdf']);
});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [ClientDashboardController::class, 'index']);
    Route::post('/dashboard/export-pdf', [ClientDashboardController::class, 'exportPdf']);
});


Route::middleware('auth:sanctum')->group(function(){
    Route::get('/admin/incidents',[AdminIncidentController::class,'index']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);
    Route::post('/admin/dashboard/export-pdf', [AdminDashboardController::class, 'exportPdf']);
});