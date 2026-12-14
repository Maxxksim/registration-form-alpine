<?php

use App\Http\Controllers\StepController;
use Illuminate\Support\Facades\Route;

Route::controller(StepController::class)->group(function () {
    Route::get('/', 'index')->name('index');
});


Route::controller(StepController::class)->group(function () {
    Route::get('/', 'index')->name('index.show');
    Route::post('/register/steps/one', 'stepOne')->name('steps.one');
});