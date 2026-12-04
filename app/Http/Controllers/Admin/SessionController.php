<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Session;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SessionController extends Controller
{
    // A4a
    public function create(Event $event)
    {
        $this->authorizeEvent($event);
        $rooms = $this->roomsOf($event);

        return view('sessions.create', compact('event', 'rooms'));
    }

    // A4b, A4c
    public function store(Request $request, Event $event)
    {
        $this->authorizeEvent($event);
        $data = $this->validateSession($request, $event);

        if ($this->roomIsBooked($data)) {
            return back()->withInput()->withErrors(['room' => 'Room already booked during this time']);
        }

        Session::create($data);

        return redirect()->route('events.show', $event)->with('message', 'Session successfully created');
    }

    // A4d
    public function edit(Event $event, Session $session)
    {
        $this->authorizeEvent($event);
        $this->ensureBelongs($event, $session);
        $rooms = $this->roomsOf($event);

        return view('sessions.edit', compact('event', 'session', 'rooms'));
    }

    // A4e
    public function update(Request $request, Event $event, Session $session)
    {
        $this->authorizeEvent($event);
        $this->ensureBelongs($event, $session);
        $data = $this->validateSession($request, $event);

        if ($this->roomIsBooked($data, $session->id)) {
            return back()->withInput()->withErrors(['room' => 'Room already booked during this time']);
        }

        $session->update($data);

        return redirect()->route('events.show', $event)->with('message', 'Session successfully updated');
    }

    private function roomsOf(Event $event)
    {
        return $event->rooms()->with('channel')->orderBy('rooms.id')->get();
    }

    private function ensureBelongs(Event $event, Session $session): void
    {
        abort_if($session->room->channel->event_id !== $event->id, 404);
    }

    private function validateSession(Request $request, Event $event): array
    {
        $roomIds = $event->rooms()->pluck('rooms.id')->all();

        $data = $request->validate([
            'type' => ['required', 'in:talk,workshop'],
            'title' => ['required', 'string', 'max:255'],
            'speaker' => ['required', 'string', 'max:45'],
            // можно выбрать только комнату своего мероприятия
            'room' => ['required', Rule::in($roomIds)],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'start' => ['required', 'date_format:Y-m-d H:i'],
            'end' => ['required', 'date_format:Y-m-d H:i', 'after:start'],
            'description' => ['required', 'string'],
        ], [
            'type.required' => 'Type is required.',
            'title.required' => 'Title is required.',
            'speaker.required' => 'Speaker is required.',
            'room.required' => 'Room is required.',
            'room.in' => 'Room is required.',
            'start.required' => 'Start is required.',
            'start.date_format' => 'Start must have the format yyyy-mm-dd HH:MM.',
            'end.required' => 'End is required.',
            'end.date_format' => 'End must have the format yyyy-mm-dd HH:MM.',
            'end.after' => 'End must be after start.',
            'description.required' => 'Description is required.',
        ]);

        return [
            'type' => $data['type'],
            'title' => $data['title'],
            'speaker' => $data['speaker'],
            'room_id' => (int) $data['room'],
            'cost' => ($data['cost'] ?? '') === '' ? null : $data['cost'],
            'start' => $data['start'].':00',
            'end' => $data['end'].':00',
            'description' => $data['description'],
        ];
    }

    /**
     * A4c: в комнате не может быть двух сессий одновременно.
     * Интервалы [start, end) пересекаются, если start < другой.end и end > другой.start.
     */
    private function roomIsBooked(array $data, ?int $exceptId = null): bool
    {
        return Session::where('room_id', $data['room_id'])
            ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))
            ->where('start', '<', $data['end'])
            ->where('end', '>', $data['start'])
            ->exists();
    }
}
