<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DemoController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/demo', [DemoController::class, 'index']);
// Route::get('/profile-entry',[DemoController::class,'profileEntry']);
// Route::get('/update',[DemoController::class,'update']);
// Route::get('/rel',[DemoController::class,'rellationDemo']);