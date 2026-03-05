<?php

use App\Http\Controllers\CardController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomRoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('roles')->group(function () {
    Route::get('/', [RoleController::class, 'index']);
    Route::get('/create', [RoleController::class, 'create']);
    Route::post('/', [RoleController::class, 'store']);
    Route::get('/{role}/edit', [RoleController::class, 'edit']);
    Route::put('/{role}', [RoleController::class, 'update']);
    Route::delete('/{role}', [RoleController::class, 'destroy']);
});

Route::get('/card', [CardController::class, 'show']);

Route::get('/join', [PlayerController::class, 'form']);
Route::post('/join', [PlayerController::class, 'store']);
Route::post('/player/{player}/kill', [PlayerController::class, 'kill']);
Route::post('/player/{player}/revive', [PlayerController::class, 'revive']);

Route::post('/room/{room}/start', [GameController::class, 'start']);
Route::post('/room/{room}/reset', [GameController::class, 'reset']);

Route::get('/room/{room}/roles', [RoomRoleController::class, 'edit']);
Route::put('/room/{room}/roles', [RoomRoleController::class, 'update']);

Route::get('/room/create', [RoomController::class, 'create']);
Route::post('/room', [RoomController::class, 'store']);
Route::get('/room/{room}', [RoomController::class, 'show']);
