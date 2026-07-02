<?php

use App\Http\Controllers\Api\BusinessProfileController;

Route::middleware('auth:sanctum')->group(function () {


    Route::get('business-profile', [BusinessProfileController::class, 'index']);

    Route::post('/business-profile', [BusinessProfileController:class, 'store']);

});
