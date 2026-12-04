<?php

namespace App\Http\Controllers;

use App\Models\Event;

abstract class Controller
{
    /**
     * Мультитенантность: организатор работает только со своими мероприятиями.
     * Чужое мероприятие -> 404 (не раскрываем даже факт его существования).
     */
    protected function authorizeEvent(Event $event): void
    {
        abort_if($event->organizer_id !== auth()->id(), 404);
    }
}
