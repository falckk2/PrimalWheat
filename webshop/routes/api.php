<?php

use App\Http\Controllers\Api\AgentProductsController;
use Illuminate\Support\Facades\Route;

// Read-only catalog feed for the AI agent service.
Route::get('/agent/products', [AgentProductsController::class, 'index'])
    ->middleware('throttle:60,1')
    ->name('api.agent.products');
