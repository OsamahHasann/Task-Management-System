<?php

use App\Http\Controllers\task_controller;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('task_maneger',task_controller::class);
// Route::get('task_maneger',task_controller::class @deleting);
