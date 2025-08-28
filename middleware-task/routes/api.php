<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'verified_account'])->group(function () {
    Route::get('/profile', function () {
        return response()->json([
            'message' => 'This is your profile',
            'user' => auth()->user(),
        ]);
    });

    Route::get('/orders', function () {
        return response()->json([
            'orders' => [
                ['id' => 1, 'item' => 'Laptop'],
                ['id' => 2, 'item' => 'Phone'],
            ]
        ]);
    });
});
