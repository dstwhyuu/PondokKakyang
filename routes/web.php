<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/availability', [RoomController::class, 'availability'])->name('availability');
Route::get('/rooms/{room:slug}', [RoomController::class, 'show'])->name('rooms.show');
Route::get('/rooms/{room:slug}/check-dates', [RoomController::class, 'checkDates'])->name('rooms.check-dates');

Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/bookings/{booking:booking_code}', [BookingController::class, 'show'])->name('bookings.show');
Route::post('/bookings/{booking:booking_code}/sync-status', [BookingController::class, 'syncStatus'])->name('bookings.sync');
