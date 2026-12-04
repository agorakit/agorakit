<?php

namespace App\Http\Controllers;

use Auth;
use App\Group;
use Context;
use Spatie\IcalendarGenerator\Components\Calendar;
use Spatie\IcalendarGenerator\Components\Event;

class IcalController extends Controller
{
    public function __construct() {}

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Create new calendar
        $calendar = Calendar::create(setting('name'));

        $groups = Context::getVisibleGroups();

        // returns the 500 most recent Agorakit events
        $calendarevents = \App\CalendarEvent::with('group')
            ->whereIn('group_id', $groups)
            ->orderBy('start', 'desc')
            ->take(500)
            ->get();

        foreach ($calendarevents as $calendarevent) {
            // Create an Icalendar event
            $calendarevent = Event::create()
                ->name($calendarevent->name)
                ->description(summary($calendarevent->body), 1000)
                ->uniqueIdentifier($calendarevent->group->name . '-' . $calendarevent->id)
                ->createdAt($calendarevent->created_at)
                ->startsAt($calendarevent->start)
                ->endsAt($calendarevent->stop)
                ->address($calendarevent->locationDisplay());

            $calendar->event($calendarevent);
        }

        return response($calendar->get())
            ->header('Content-Type', 'text/calendar')
            ->header('charset', 'utf-8');
    }
}
