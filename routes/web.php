<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\WebhookController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [IndexController::class, 'index']);
Route::post('/webhook', [WebhookController::class, 'webhook']);
Route::get('/webhookinfo', [WebhookController::class, 'webhookinfo']);