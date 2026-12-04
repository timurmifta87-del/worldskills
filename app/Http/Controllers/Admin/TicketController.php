<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // A3a
    public function create(Event $event)
    {
        $this->authorizeEvent($event);

        return view('tickets.create', compact('event'));
    }

    // A3b
    public function store(Request $request, Event $event)
    {
        $this->authorizeEvent($event);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:45'],
            'cost' => ['required', 'numeric', 'min:0'],
            'special_validity' => ['nullable', 'in:amount,date'],
            'amount' => ['required_if:special_validity,amount', 'nullable', 'integer', 'min:1'],
            'valid_until' => ['required_if:special_validity,date', 'nullable', 'date'],
        ], [
            'name.required' => 'Name is required.',
            'cost.required' => 'Cost is required.',
            'amount.required_if' => 'Amount is required.',
            'amount.min' => 'Amount must be at least 1.',
            'valid_until.required_if' => 'Date is required.',
            'valid_until.date' => 'Date must have the format yyyy-mm-dd HH:MM.',
        ]);

        // Правило валидности хранится в special_validity как JSON (формат как в дампе)
        $validity = null;
        if ($data['special_validity'] === 'amount') {
            $validity = json_encode(['type' => 'amount', 'amount' => (int) $data['amount']]);
        } elseif ($data['special_validity'] === 'date') {
            $validity = json_encode(['type' => 'date', 'date' => Carbon::parse($data['valid_until'])->format('Y-m-d H:i:s')]);
        }

        $event->tickets()->create([
            'name' => $data['name'],
            'cost' => $data['cost'],
            'special_validity' => $validity,
        ]);

        return redirect()->route('events.show', $event)->with('message', 'Ticket successfully created');
    }
}
