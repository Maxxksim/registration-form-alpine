<?php

use App\Http\Controllers\StepController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::controller(StepController::class)->group(function () {
    Route::get('/', 'index')->name('index.show');
    Route::get('/register/start', 'startOver')->name('start.over');


    Route::prefix('register/steps')->name('steps.')->group(function () {
        Route::post('/one', 'stepOne')->name('one.store');
        Route::post('/two', 'stepTwo')->name('two.store');
        Route::get('/back', 'back')->name('back');
    });
});

Route::get('/members', [UserController::class, 'index'])->name('members.index');