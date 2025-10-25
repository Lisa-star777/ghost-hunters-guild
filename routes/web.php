<?php

use App\Http\Controllers\GuildController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GuildController::class, 'showForm'])->name('guild.form');
Route::post('/register', [GuildController::class, 'register'])->name('guild.register');