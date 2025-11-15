<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index()
    {
        $events = Event::where('user_id', Auth::id())->get();

        $calendarEvents = $events->map(function ($event) {
            return [
                'title' => $event->name,
                'start' => $event->start_time,
                'end' => $event->end_time,
                'url' => route('events.show', $event),
            ];
        });

        return view('calendar.index', compact('calendarEvents'));
    }
}
