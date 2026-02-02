<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZohoController;

Route::get('/', function () {
    return response()->json(['message' => 'API works!']);
});

Route::post('/zoho/submitForm', [ZohoController::class, 'submitForm']);
