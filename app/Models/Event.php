<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public $timestamps = false;

    protected $fillable = ['organizer_id', 'name', 'slug', 'date'];

    public function organizer()
    {
        return $this->belongsTo(Organizer::class);
    }

    public function channels()
    {
        return $this->hasMany(Channel::class);
    }

    public function tickets()
    {
        return $this->hasMany(EventTicket::class);
    }

    public function rooms()
    {
        return $this->hasManyThrough(Room::class, Channel::class);
    }

    public function registrations()
    {
        return $this->hasManyThrough(Registration::class, EventTicket::class, 'event_id', 'ticket_id');
    }

    /** Все сессии мероприятия (event -> channels -> rooms -> sessions). */
    public function sessionsQuery()
    {
        return Session::whereHas('room.channel', fn ($q) => $q->where('event_id', $this->id));
    }

    public function ratings()
    {
        return $this->hasMany(EventRating::class);
    }
}
