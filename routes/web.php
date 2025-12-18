<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\ProviderController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/{provider}/redirect',[ProviderController::class,'redirect']);
Route::get('/auth/{provider}/callback', [ProviderController::class,'callback']);

// Central Dashboard (Reader/Redirector)
Route::get('/dashboard', [UserController::class, 'home'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Admin only
Route::get('/admin/dashboard', [UserController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

// Editor only
Route::get('/editor/dashboard', [UserController::class, 'editorIndex'])
    ->middleware(['auth', 'editor'])
    ->name('editor.dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
