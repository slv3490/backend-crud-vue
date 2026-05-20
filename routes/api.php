<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::post("/login", [AuthController::class, "login"])->name("login");
Route::post("/register", [AuthController::class, "register"])->name("register");

Route::middleware("auth:sanctum")->group(function () {
    Route::resource("posts", PostController::class);
    Route::get("/user", [AuthController::class, "getUser"])->name("auth.user");
    Route::post("/logout", [AuthController::class, "logout"])->name("auth.logout");
});