<?php

use App\Http\Controllers;
use App\Http\Controllers\BlockController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GamePriceController;
use App\Http\Controllers\GameSeatController;
use App\Http\Controllers\OfficialController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\RowCategoryController;
use App\Http\Controllers\RowController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\StadiumController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Public routes
GameController::getRoutes();
TeamController::getRoutes();
PlayerController::getRoutes();
StadiumController::getRoutes();
BlockController::getRoutes();
RowCategoryController::getRoutes();
RowController::getRoutes();
SeatController::getRoutes();
OfficialController::getRoutes();
GamePriceController::getRoutes();
GameSeatController::getRoutes();
OrderController::getRoutes(); // these include auth middleware inside
TicketController::getRoutes();