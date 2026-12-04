<?php

namespace App\Http\Controllers;

use App\Group;
use Carbon\Carbon;
use Spatie\IcalendarGenerator\Components\Calendar;
use Spatie\IcalendarGenerator\Components\Event;

class GroupIcalController extends Controller
{
    public function __construct() {}

    /**
     * Renders an ical file for a specific group.
     */
    public function index(Group $group)
    {
        $this->authorize('view-calendarevents', $group);

        // Create new calendar
        $calendar = Calendar::create(setting('name') . ' : ' . $group->name);
        $calendar->description(summary($group->body, 500));



        // returns the 500 most recent events
        $calendarevents = $group->calendarevents()->orderBy('start', 'desc')->take(500)->get();

        foreach ($calendarevents as $calendarevent) {
            // Create an event
            $calendarevent = Event::create()
                ->name($calendarevent->name)
                ->description(summary($calendarevent->body), 1000)
                ->uniqueIdentifier($group->name . '-' . $calendarevent->id)
                ->createdAt($calendarevent->created_at)
                ->startsAt($calendarevent->start)
                ->endsAt($calendarevent->stop)
                ->address($calendarevent->locationDisplay());

            $calendar->event($calendarevent);
        }

        return response($calendar->get())
            ->header('Content-Type', 'text/calendar')
            ->header('charset', 'utf-8');

        // or :
        return response($calendar->get(), 200, [
            'Content-Type' => 'text/calendar',
            'Content-Disposition' => 'attachment; filename="my-awesome-calendar.ics"',
            'charset' => 'utf-8',
        ]);
    }
}
