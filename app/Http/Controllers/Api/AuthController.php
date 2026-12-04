<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendee;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // B3a: вход по фамилии + 6-значному регистрационному коду
    public function login(Request $request)
    {
        $lastname = (string) $request->input('lastname', '');
        $code = (string) $request->input('registration_code', '');

        $attendee = ($lastname !== '' && $code !== '')
            ? Attendee::where('lastname', $lastname)->where('registration_code', $code)->first()
            : null;

        if (! $attendee) {
            return response()->json(['message' => 'Invalid login'], 401);
        }

        // токен по ТЗ — md5-хеш username, действует до logout
        $attendee->login_token = md5($attendee->username);
        $attendee->save();

        return response()->json([
            'firstname' => $attendee->firstname,
            'lastname' => $attendee->lastname,
            'username' => $attendee->username,
            'email' => $attendee->email,
            'token' => $attendee->login_token,
        ]);
    }

    // B3b
    public function logout(Request $request)
    {
        $token = (string) $request->query('token', '');
        $attendee = $token !== '' ? Attendee::where('login_token', $token)->first() : null;

        if (! $attendee) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        $attendee->login_token = null;
        $attendee->save();

        return response()->json(['message' => 'Logout success']);
    }
}
