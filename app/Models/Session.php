<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Сессия мероприятия (таблица `sessions` из дампа, не путать с сессиями Laravel).
 */
class Session extends Model
{
    public $timestamps = false;

    protected $table = 'sessions';

    protected $fillable = ['room_id', 'title', 'description', 'speaker', 'start', 'end', 'type', 'cost'];

    protected $casts = [
        'start' => 'datetime',
        'end' => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function sessionRegistrations()
    {
        return $this->hasMany(SessionRegistration::class);
    }

    public function ratings()
    {
        return $this->hasMany(SessionRating::class);
    }
}
