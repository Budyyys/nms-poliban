<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NetwatchController;
use App\Http\Controllers\MikrotikController;

Route::get('/mikrotik/test', [MikrotikController::class, 'getArpWithHostname'])->name('mikrotik.ArpWithHostname');
Route::post('/netwatch', [NetwatchController::class, 'update']);