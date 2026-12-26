<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('club')->get();
        return view('events.index', compact('events'));
    }

    public function show(Event $event)
    {
        $event->load('club');
        return view('events.show', compact('event'));
    }
}