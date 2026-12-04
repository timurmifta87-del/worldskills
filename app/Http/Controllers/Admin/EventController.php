<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    // A2a: только мероприятия текущего организатора, по дате по возрастанию, с числом регистраций
    public function index()
    {
        $events = Event::where('organizer_id', auth()->id())
            ->withCount('registrations')
            ->orderBy('date')
            ->get();

        return view('events.index', compact('events'));
    }

    // A2b
    public function create()
    {
        return view('events.create');
    }

    // A2c, A2d, A2e
    public function store(Request $request)
    {
        $data = $this->validateEvent($request);
        $data['organizer_id'] = auth()->id();

        $event = Event::create($data);

        return redirect()->route('events.show', $event)->with('message', 'Event successfully created');
    }

    // A2h
    public function show(Event $event)
    {
        $this->authorizeEvent($event);

        $event->load(['tickets', 'channels.rooms', 'channels' => fn ($q) => $q->withCount('rooms', 'sessions')]);

        $sessions = $event->sessionsQuery()->with('room.channel')->orderBy('start')->get();
        $rooms = $event->rooms()->with('channel')->orderBy('rooms.id')->get();

        return view('events.show', compact('event', 'sessions', 'rooms'));
    }

    // A2f
    public function edit(Event $event)
    {
        $this->authorizeEvent($event);

        return view('events.edit', compact('event'));
    }

    // A2g
    public function update(Request $request, Event $event)
    {
        $this->authorizeEvent($event);

        $event->update($this->validateEvent($request, $event));

        return redirect()->route('events.show', $event)->with('message', 'Event successfully updated');
    }

    private function validateEvent(Request $request, ?Event $event = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:45'],
            'slug' => [
                'required',
                'max:45',
                'regex:/^[a-z0-9-]+$/',
                // slug уникален в пределах одного организатора
                Rule::unique('events', 'slug')
                    ->where('organizer_id', auth()->id())
                    ->ignore($event?->id),
            ],
            'date' => ['required', 'date_format:Y-m-d'],
        ], [
            'name.required' => 'Name is required.',
            'slug.required' => "Slug must not be empty and only contain a-z, 0-9 and '-'",
            'slug.regex' => "Slug must not be empty and only contain a-z, 0-9 and '-'",
            'slug.unique' => 'Slug is already used',
            'date.required' => 'Date is required.',
            'date.date_format' => 'Date must have the format yyyy-mm-dd.',
        ]);
    }
}
