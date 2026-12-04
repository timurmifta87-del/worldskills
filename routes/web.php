<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ChannelController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\TicketController;
use Illuminate\Support\Facades\Route;

// ---------- Вход / выход организатора (A1) ----------
Route::middleware(['guest', 'nocache'])->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// ---------- Интерфейс организатора (только после входа) ----------
Route::middleware(['auth', 'nocache'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // A2 мероприятия
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');

    // A3 билеты
    Route::get('/events/{event}/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/events/{event}/tickets', [TicketController::class, 'store'])->name('tickets.store');

    // A4 сессии
    Route::get('/events/{event}/sessions/create', [SessionController::class, 'create'])->name('sessions.create');
    Route::post('/events/{event}/sessions', [SessionController::class, 'store'])->name('sessions.store');
    Route::get('/events/{event}/sessions/{session}/edit', [SessionController::class, 'edit'])->name('sessions.edit');
    Route::put('/events/{event}/sessions/{session}', [SessionController::class, 'update'])->name('sessions.update');

    // A5 каналы
    Route::get('/events/{event}/channels/create', [ChannelController::class, 'create'])->name('channels.create');
    Route::post('/events/{event}/channels', [ChannelController::class, 'store'])->name('channels.store');

    // A6 комнаты
    Route::get('/events/{event}/rooms/create', [RoomController::class, 'create'])->name('rooms.create');
    Route::post('/events/{event}/rooms', [RoomController::class, 'store'])->name('rooms.store');

    // A7 отчёт "Room capacity"
    Route::get('/events/{event}/reports/capacity', [ReportController::class, 'index'])->name('reports.capacity');
});
