<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventTicket;
use App\Models\Organizer;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    // B4a: регистрация на мероприятие + покупка билета (+ запись на сессии)
    public function store(Request $request, string $organizerSlug, string $eventSlug)
    {
        $attendee = $request->attributes->get('attendee');

        $organizer = Organizer::where('slug', $organizerSlug)->first();
        if (! $organizer) {
            return response()->json(['message' => 'Organizer not found'], 404);
        }
        $event = Event::where('organizer_id', $organizer->id)->where('slug', $eventSlug)->first();
        if (! $event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        $alreadyRegistered = Registration::where('attendee_id', $attendee->id)
            ->whereHas('ticket', fn ($q) => $q->where('event_id', $event->id))
            ->exists();
        if ($alreadyRegistered) {
            return response()->json(['message' => 'User already registered'], 401);
        }

        // билет должен принадлежать этому мероприятию и проходить проверку правила валидности
        $ticket = EventTicket::where('id', $request->input('ticket_id'))->where('event_id', $event->id)->first();
        if (! $ticket || ! $ticket->isAvailable()) {
            return response()->json(['message' => 'Ticket is no longer available'], 401);
        }

        // session_ids необязательны; берём только сессии этого мероприятия
        $sessionIds = collect((array) $request->input('session_ids', []))
            ->map(fn ($id) => (int) $id)->unique()->values();
        if ($sessionIds->isNotEmpty()) {
            $validIds = $event->sessionsQuery()->whereIn('id', $sessionIds)->pluck('id');
            if ($validIds->count() !== $sessionIds->count()) {
                return response()->json(['message' => 'Invalid session_ids'], 422);
            }
        }

        DB::transaction(function () use ($attendee, $ticket, $sessionIds) {
            $registration = Registration::create([
                'attendee_id' => $attendee->id,
                'ticket_id' => $ticket->id,
                'registration_time' => now(),
            ]);
            foreach ($sessionIds as $id) {
                $registration->sessionRegistrations()->create(['session_id' => $id]);
            }
        });

        return response()->json(['message' => 'Registration successful']);
    }

    // B4b: регистрации текущего участника, по id по возрастанию
    public function index(Request $request)
    {
        $attendee = $request->attributes->get('attendee');

        $registrations = Registration::where('attendee_id', $attendee->id)
            ->with(['ticket.event.organizer', 'sessionRegistrations'])
            ->orderBy('id')
            ->get();

        return response()->json([
            'registrations' => $registrations->map(fn ($r) => [
                'event' => EventController::eventSummary($r->ticket->event),
                'session_ids' => $r->sessionRegistrations->pluck('session_id')->sort()->values(),
            ])->values(),
        ]);
    }
}
