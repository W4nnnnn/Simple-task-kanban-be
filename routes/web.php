<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

Route::get('/debug-log', function (Request $request) {
    Log::info('Debug log route accessed', [
        'request' => $request->all(),
        'headers' => $request->headers->all(),
    ]);
    return response()->json(['message' => 'Debug log entry created']);
});
