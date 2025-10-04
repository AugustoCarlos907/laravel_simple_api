<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

Route::get('/status',[ApiController::class,'status']);
Route::get('/clients',[ApiController::class,'clients']);
Route::get('/create-client',[ApiController::class,'createClient']);
Route::post('/client/{id}',[ApiController::class,'showClient']);
Route::post('/update-client/{id}',[ApiController::class,'updateClient']);
Route::delete('/delete-client/{id}',[ApiController::class,'deleteClient']);