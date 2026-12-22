<?php

use App\Domain\Geography\Http\Controllers\CityController;
use App\Domain\Workshop\Http\Controllers\WorkshopController;
use App\Domain\Workshop\Http\Controllers\WorkshopMemberController;
use App\Http\Controllers\Administration\UserController;
use App\Http\Controllers\Identity\AuthController;
use App\Http\Controllers\Identity\EmailVerificationController;
use App\Http\Controllers\Identity\LogoutController;
use App\Http\Controllers\Identity\RegisterController;
use App\Http\Controllers\Identity\ResetPasswordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('register', [RegisterController::class, 'register'])->name('register');
Route::post('login', [AuthController::class, 'login'])->name('login');
Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware(['auth:sanctum'])
    ->name('verification.verify');

Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
    ->middleware(['auth:sanctum'])
    ->name('verification.send');

Route::post('/forgot-password', [ResetPasswordController::class, 'forgot'])
    ->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'reset'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'update'])
    ->middleware('guest')
    ->name('password.update');

Route::post('/logout', [LogoutController::class, 'logout'])
    ->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('users', [UserController::class, 'index'])->name('admin.users.index');

    Route::apiResource('cities', CityController::class)->names([
        'idnex' => 'admin.cities.index',
        'store' => 'admin.cities.store',
        'show' => 'admin.cities.show',
        'update' => 'admin.cities.update',
        'destroy' => 'admin.cities.destroy',
    ]);

    Route::apiResource('workshops', WorkshopController::class)->names([
        'index' => 'admin.workshops.index',
        'store' => 'admin.workshops.store',
        'show' => 'admin.workshops.show',
        'update' => 'admin.workshops.update',
        'destroy' => 'admin.workshops.destroy',
    ]);

    Route::apiResource('workshops.members', WorkshopMemberController::class)
        ->scoped(['workshop' => 'id', 'member' => 'id'])
        ->names([
            'index' => 'admin.workshops.members.index',
            'store' => 'admin.workshops.members.store',
            'show' => 'admin.workshops.members.show',
            'update' => 'admin.workshops.members.update',
            'destroy' => 'admin.workshops.members.destroy',
        ]);
});
