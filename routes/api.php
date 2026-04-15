<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/webhook', function (Request $request) {

    // Save to file
    file_put_contents(
        storage_path('logs/webhook.txt'),
        json_encode($request->all()) . PHP_EOL,
        FILE_APPEND
    );

    // Return response
    return response()->json([
        'received' => $request->all()
    ]);
});