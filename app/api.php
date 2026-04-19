<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        "status" => "online",
        "version" => "1.0.0",
        "environment" => "docker"
    ], 200);
});
