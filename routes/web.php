<?php

use App\Http\Controllers\StepController;
use Illuminate\Support\Facades\Route;

Route::controller(StepController::class)->group(function () {
    Route::get('/', 'index')->name('index.show');
    Route::post('/register/steps/one', 'stepOne')->name('steps.one');
    Route::post('/register/steps/two', 'stepTwo')->name('steps.two');
    Route::get('/register/start', 'startOver')->name('start.over');
});