<?php
use App\Core\Route;
use App\Controllers\UserController;
use App\Controllers\HomeController;
use App\Controllers\LoginController;

Route::resource("users", UserController::class);
Route::resource("home", HomeController::class);
//Route::resource("login", LoginController::class);


// Route لصفحة تسجيل الدخول (GET)
Route::get('/login', [LoginController::class, 'index']);

// Route لمعالجة تسجيل الدخول (POST)
Route::post('/loginprocess', [LoginController::class, 'loginprocess']);

// Route للصفحة الرئيسية بعد تسجيل الدخول (Dashboard)
Route::get('/dashboard', [LoginController::class, 'dashboard']);

// Route لتسجيل الخروج
Route::get('/logout', [LoginController::class, 'logout']);