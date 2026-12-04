<?php

namespace App\Services;

use App\CalendarEvent;
use Illuminate\Database\Eloquent\Collection;

class CalendarEventService
{

    /**
     * Converts a CalendarEvent to a json representation that can be understood by fullcalendar JS
     */
    public static function calendarEventToFullCalendarJson(CalendarEvent $calendarevent): array
    {
        $json_event['id'] = $calendarevent->id;
        $json_event['title'] = $calendarevent->name . ' (' . $calendarevent->group->name . ')';
        $json_event['description'] = strip_tags(summary($calendarevent->body)) . ' <br/> ' . $calendarevent->locationDisplay();
        $json_event['body'] = strip_tags(summary($calendarevent->body));
        $json_event['summary'] = strip_tags(summary($calendarevent->body));
        $json_event['tooltip'] =  '<strong>' . strip_tags(summary($calendarevent->name)) . '</strong>';
        $json_event['tooltip'] .= '<div>' . strip_tags(summary($calendarevent->body)) . '</div>';
        $json_event['location'] = $calendarevent->locationDisplay();
        $json_event['start'] = $calendarevent->start->toIso8601String();
        $json_event['end'] = $calendarevent->stop->toIso8601String();
        $json_event['url'] = route('groups.calendarevents.show', [$calendarevent->group, $calendarevent]);
        $json_event['group_url'] = route('groups.calendarevents.index', [$calendarevent->group]);
        $json_event['group_name'] = $calendarevent->group->name;
        $json_event['color'] = $calendarevent->group->color();

        if ($calendarevent->attending->count() > 0) {
            $json_event['tooltip'] .= '<strong class="mt-2">' . trans('Users attending') . '</strong>';
            $json_event['tooltip'] .= '<div>' . implode(', ', $calendarevent->attending->pluck('username')->toArray()) . '</div>';
        }

        return $json_event;
    }

    /**
     * Converts a CalendarEvent collection to a json representation that can be understood by fullcalendar JS
     */
    public static function calendarEventsToFullCallendarJson(Collection $calendarevents): array
    {
        $json_events = [];
        foreach ($calendarevents as $calendarevent) {
            $json_events[] = self::calendarEventToFullCalendarJson($calendarevent);
        }

        // Remove non UTF-8 chars (see https://stackoverflow.com/questions/31115982/malformed-utf-8-characters-possibly-incorrectly-encoded-in-laravel)
        return mb_convert_encoding($json_events, 'UTF-8', 'UTF-8');
    }
}
