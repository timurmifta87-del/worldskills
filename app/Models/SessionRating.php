<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionRating extends Model
{
    public $timestamps = false;

    protected $fillable = ['attendee_id', 'session_id', 'rating', 'comment', 'rated_at'];

    protected $casts = ['rated_at' => 'datetime'];

    public function attendee()
    {
        return $this->belongsTo(Attendee::class);
    }

    public function session()
    {
        return $this->belongsTo(Session::class);
    }
}
