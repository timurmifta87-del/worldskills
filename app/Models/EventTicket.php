<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class EventTicket extends Model
{
    public $timestamps = false;

    protected $fillable = ['event_id', 'name', 'cost', 'special_validity'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class, 'ticket_id');
    }

    /** special_validity хранится JSON-строкой: {"type":"date","date":"..."} или {"type":"amount","amount":50} */
    public function validity(): ?array
    {
        return $this->special_validity ? json_decode($this->special_validity, true) : null;
    }

    /**
     * Описание билета по ТЗ:
     * null | "Available until September 1, 2019" | "30 tickets available"
     */
    public function description(): ?string
    {
        $v = $this->validity();
        if (! $v) {
            return null;
        }
        if ($v['type'] === 'date') {
            return 'Available until '.Carbon::parse($v['date'])->format('F j, Y');
        }
        if ($v['type'] === 'amount') {
            return $v['amount'].' tickets available';
        }

        return null;
    }

    /** Можно ли ещё купить билет (проверка правила валидности). */
    public function isAvailable(): bool
    {
        $v = $this->validity();
        if (! $v) {
            return true;
        }
        if ($v['type'] === 'date') {
            // date без времени — билет доступен весь этот день
            $until = Carbon::parse($v['date']);
            if (strlen(trim($v['date'])) <= 10) {
                $until = $until->endOfDay();
            }

            return now()->lte($until);
        }
        if ($v['type'] === 'amount') {
            return $this->registrations()->count() < (int) $v['amount'];
        }

        return true;
    }
}
