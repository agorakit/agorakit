<?php

namespace App\Http\Controllers;

use App\CalendarEvent;
use App\Group;
use App\Participation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use URL;

/**
 * This controller allow users to attend or not to events.
 */
class ParticipationController extends Controller
{
    public function edit(Request $request, Group $group, CalendarEvent $calendarevent)
    {
        $this->authorize('participate', $calendarevent);

        session()->put('url.intended', URL::previous());

        $participation = Participation::firstOrNew(['user_id' => $request->user()->id, 'calendar_event_id' => $calendarevent->id]);

        return view('participation.edit')
            ->with('participation', $participation);
    }

    public function update(Request $request, Group $group, CalendarEvent $calendarevent)
    {
        $this->authorize('participate', $calendarevent);

        if ($calendarevent->isRegistrationClosed(Carbon::now())) {
            abort(404, trans('Registration closed'));
        }

        $rsvp = Participation::firstOrNew(['user_id' => $request->user()->id, 'calendar_event_id' => $calendarevent->id]);
        $rsvp->notification = $request->input('notification');
        $rsvp->status = $request->input('participation');
        $rsvp->save();
        flash(trans('Resource updated successfully'));

        return redirect()->intended(route('groups.calendarevents.show', [$group, $calendarevent]));
    }

    /**
     * This one is called as get to quickly change partipation status
     */
    public function set(Request $request, Group $group, CalendarEvent $calendarevent, $status)
    {
        $this->authorize('participate', $calendarevent);

        if ($calendarevent->isRegistrationClosed(Carbon::now())) {
            abort(400, trans('Registration closed'));
        }

        $rsvp = Participation::firstOrNew(['user_id' => $request->user()->id, 'calendar_event_id' => $calendarevent->id]);
        //$rsvp->notification = $request->input('notification');

        if ($status == 'yes') {
            $rsvp->status = Participation::PARTICIPATE;
        } elseif ($status == 'no') {
            $rsvp->status = Participation::WONT_PARTICIPATE;
        } elseif ($status == 'maybe') {
            $rsvp->status = Participation::UNDECIDED;
        }

        $rsvp->save();

        return redirect()->back();
    }
}
