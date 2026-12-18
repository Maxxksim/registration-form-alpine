<?php

declare(strict_types=1);

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\StepController;
use Illuminate\Support\Facades\Route;

Route::controller(StepController::class)->group(function () {
    Route::get('/', 'index')->name('index.show');
    Route::get('/register/start', 'startOver')->name('start.over');

    Route::prefix('register/steps')->name('steps.')->group(function () {
        Route::post('/one', 'stepOne')->middleware('step:one')->name('one.store');
        Route::post('/two', 'stepTwo')->middleware('step:two')->name('two.store');
        Route::get('/back', 'back')->middleware('step:two')->name('back');
    });
});

Route::get('/members', [MemberController::class, 'index'])->name('members.index');
Route::get('/admin/panel', [AdminPanelController::class, 'index'])->name('admin.panel');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'index'])->name('admin.login.index');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
});

Route::middleware('auth')->group(function () {
    Route::patch('/admin/members/{member}', [MemberController::class, 'update'])->name('admin.members.update');
    Route::patch('/admin/members/{member}/visibility', [MemberController::class, 'switchVisibility'])->name('admin.members.visibility');
    Route::delete('/admin/members/{member}', [MemberController::class, 'delete'])->name('admin.members.delete');
});
