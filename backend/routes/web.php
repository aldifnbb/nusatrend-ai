<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json(['service' => 'NusaTrend AI', 'api' => '/api/v1', 'health' => '/up']));
