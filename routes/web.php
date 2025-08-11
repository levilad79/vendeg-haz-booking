<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\BookingWizard;
use App\Livewire\Admin\BookingsIndex;
use App\Http\Controllers\IcalController;
use App\Livewire\Calendar\Month as CalendarMonth;

Route::get('/', BookingWizard::class)->name('booking');

Route::prefix('admin')->group(function () {
    Route::get('/bookings', BookingsIndex::class)->name('admin.bookings');
});

Route::get('/rooms/{room}/ical.ics', [IcalController::class,'room'])->name('rooms.ical');

Route::get('/rooms/{room}/calendar', CalendarMonth::class)->name('rooms.calendar');
