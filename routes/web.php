<?php

use App\Http\Controllers\CommentaireController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('welcome');

Route::get('/forgot-password', [LoginController::class, 'showForgetPassword'])->name('showForgetPassword');
Route::post('/forgot-password', [LoginController::class, 'forgetPassword'])->name('forgetPassword');
Route::get('/reset-password/{token}', [LoginController::class, 'resetPassword'])->name('password.reset');
Route::post('/reset-password', [LoginController::class, 'postResetPassword'])->name('postResetPassword');

Route::middleware('guest')->group(function () {

    Route::get('/register', [LoginController::class, 'showRegister'])->name('showRegister');
    Route::post('/register', [LoginController::class, 'postRegister'])->name('postRegister');
    Route::get('/login', [LoginController::class, 'showLogin'])->name('showLogin');
    Route::post('/login', [LoginController::class, 'postLogin'])->name('postLogin');
    Route::get('/verify_email/{hash}', [LoginController::class, 'verifyEmail'])->name('verifyEmail');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::resource('publications', PublicationController::class);
    Route::controller(PublicationController::class)->group(function () {
        Route::get('/historiquePublications', 'showHistorique')->name('historiquePublications');
        Route::post('/restorePublication/{id}', 'restore')->name('restorePublication');
        Route::delete('/hardDeletePublication/{id}',  'hardDelete')->name('hardDeletePublication');
    });

    Route::resource('profiles', ProfileController::class);
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/historiqueProfiles', 'showHistorique')->name('historiqueProfiles');
        Route::post('/restoreProfile/{id}', 'restore')->name('restoreProfile');
        Route::delete('/hardDeleteProfile/{id}',  'hardDelete')->name('hardDeleteProfile');
    });

    Route::post('/like/{publication}', [LikeController::class, 'likePub'])->name('likePub');
    Route::post('/store/{publication}', [CommentaireController::class, 'store'])->name('commentaires.store');
});
