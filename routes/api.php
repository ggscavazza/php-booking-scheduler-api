<?php

declare(strict_types=1);

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', static fn () => response()->json(['status' => 'UP']));
    Route::post('/bookings', [BookingController::class, 'store']);
});
