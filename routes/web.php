<?php

use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InvitationController::class, 'index']);
Route::post('/rsvp', [InvitationController::class, 'storeRsvp']);
Route::get('/wishes', [InvitationController::class, 'getWishes']);
Route::post('/wishes', [InvitationController::class, 'storeWish']);