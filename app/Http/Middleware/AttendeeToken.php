<?php

namespace App\Http\Middleware;

use App\Models\Attendee;
use Closure;
use Illuminate\Http\Request;

/**
 * Проверка токена участника (?token=...). Токен = md5(username),
 * сохраняется в attendees.login_token при входе и очищается при выходе.
 */
class AttendeeToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = (string) $request->query('token', '');
        $attendee = $token !== '' ? Attendee::where('login_token', $token)->first() : null;

        if (! $attendee) {
            return response()->json(['message' => 'User not logged in'], 401);
        }

        $request->attributes->set('attendee', $attendee);

        return $next($request);
    }
}
