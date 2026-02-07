<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EventController;

Route::get('/', function () {
    return redirect('/events');
});

Route::resource('events', EventController::class);