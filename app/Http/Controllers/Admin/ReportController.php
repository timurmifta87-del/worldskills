<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;

class ReportController extends Controller
{
    /**
     * A7: заполняемость комнат.
     * talk     — регистрация на сессию не нужна, на неё может прийти каждый, у кого есть билет
     *            на мероприятие -> участники = все регистрации мероприятия;
     * workshop — нужна отдельная регистрация -> участники = записи в session_registrations.
     */
    public function index(Event $event)
    {
        $this->authorizeEvent($event);

        $eventRegistrations = $event->registrations()->count();

        $sessions = $event->sessionsQuery()
            ->with('room')
            ->withCount('sessionRegistrations')
            ->orderBy('start')
            ->get();

        $chart = $sessions->map(fn ($s) => [
            'title' => $s->title,
            'capacity' => (int) $s->room->capacity,
            'attendees' => $s->type === 'workshop' ? $s->session_registrations_count : $eventRegistrations,
        ])->values();

        return view('reports.index', compact('event', 'chart'));
    }
}
