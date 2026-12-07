<?php

namespace App\Http\Controllers;

use App\CalendarEvent;
use App\Group;
use App\Services\CalendarEventService;
use Auth;
use Carbon\Carbon;
use Gate;
use Illuminate\Http\Request;

class GroupCalendarEventController extends Controller
{
    public function __construct()
    {
        $this->middleware('verified', ['only' => ['create', 'store', 'edit', 'update', 'destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request, Group $group)
    {
        $this->authorize('view-calendarevents', $group);

        $view = 'grid';

        if (Auth::check()) {
            if (Auth::user()->getPreference('calendar')) {
                if (Auth::user()->getPreference('calendar') == 'list') {
                    $view = 'list';
                } else {
                    $view = 'grid';
                }
            }

            if ($request->input('type') == 'list') {
                Auth::user()->setPreference('calendar', 'list');
                $view = 'list';
            }

            if ($request->input('type') == 'grid') {
                Auth::user()->setPreference('calendar', 'grid');
                $view = 'grid';
            }
        } else {
            if ($request->input('type') == 'list') {
                $view = 'list';
            }

            if ($request->input('type') == 'grid') {
                $view = 'grid';
            }
        }

        if ($view == 'list') {
            $calendarevents = $group->calendarevents()
                ->with('user', 'group', 'tags')
                ->orderBy('start', 'asc')
                ->where(function ($query) {
                    $query->where('start', '>', Carbon::now()->subDay())
                        ->orWhere('stop', '>', Carbon::now()->addDay());
                })
                ->paginate(10);

            return view('calendarevents.index')
                ->with('type', 'list')
                ->with('title', $group->name . ' - ' . trans('Calendar'))
                ->with('calendarevents', $calendarevents)
                ->with('group', $group)
                ->with('tab', 'calendarevents');
        }

        return view('calendarevents.index')
            ->with('type', 'grid')
            ->with('group', $group)
            ->with('tab', 'calendarevents');
    }

    public function indexJson(Request $request, Group $group)
    {
        $this->authorize('view-calendarevents', $group);

        // load of events between start and stop provided by calendar js
        if ($request->has('start') && $request->has('end')) {
            $calendarevents = $group->calendarevents()
                ->with('user', 'group', 'tags')
                ->where('start', '>', Carbon::parse($request->input('start'))->subMonth())
                ->where('stop', '<', Carbon::parse($request->input('end'))->addMonth())
                ->orderBy('start', 'asc')->get();
        } else {
            $calendarevents = $group->calendarevents()->orderBy('start', 'asc')->get();
        }

        return CalendarEventService::calendarEventsToFullCallendarJson($calendarevents);
    }


    /**
     * Prepare locations list for web menu
     */
    public function getListedLocations(Group $group)
    {
        $listed_locations = [];
        foreach (Auth::user()->groups as $user_group) {
            foreach ($user_group->getNamedLocations() as $key => $location) {
                if (!array_key_exists($key, $listed_locations)) {
                    if ($location->city) {
                        $listed_locations[$key] = $location->name . " (" . $location->city . ")";
                    } else {
                        $listed_locations[$key] = $location->name;
                    }
                }
            }
        }
        return $listed_locations;
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(Request $request, Group $group)
    {
        if ($group->exists) {
            $this->authorize('create-calendarevent', $group);
        }

        // preload the event to duplicate if present in url to allow easy duplication of an existing event
        if ($request->has('duplicate')) {
            $calendarevent = CalendarEvent::findOrFail($request->input('duplicate'));
            $this->authorize('view', $calendarevent);
        } else {
            $calendarevent = new CalendarEvent();

            if ($request->input('start')) {
                $calendarevent->start = Carbon::parse($request->input('start'));
            } else {
                $calendarevent->start = Carbon::now();
            }

            if ($request->input('stop')) {
                $calendarevent->stop = Carbon::parse($request->input('stop'));
            }

            // handle the case where the event is exactly one (ore more) day duration : it's a full day event, remove one second

            if ($calendarevent->start->hour == 0 && $calendarevent->start->minute == 0 && $calendarevent->stop->hour == 0 && $calendarevent->stop->minute == 0) {
                $calendarevent->stop = Carbon::parse($request->input('stop'))->subSecond();
            }
        }

        if ($request->input('title')) {
            $calendarevent->name = $request->input('title');
        }

        if ($request->has('location')) {
            $calendarevent->location = $request->input('location');
        }

        $calendarevent->group()->associate($group);

        return view('calendarevents.create')
            ->with('calendarevent', $calendarevent)
            ->with('model', $calendarevent)
            ->with('group', $group)
            ->with('allowedTags', $calendarevent->getTagsInUse())
            ->with('newTagsAllowed', $calendarevent->areNewTagsAllowed())
            ->with('listedLocation', null)
            ->with('listedLocations', $this->getListedLocations($calendarevent->group))
            ->with('tab', 'calendarevent');

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request, Group $group)
    {
        // if no group is in the route, it means user choose the group using the dropdown
        if (!$group->exists) {
            $group = Group::findOrFail($request->input('group'));
        }

        $this->authorize('create-calendarevent', $group);

        $calendarevent = new CalendarEvent();

        $calendarevent->name = $request->input('name');
        $calendarevent->body = $request->input('body');

        try {
            $calendarevent->start = Carbon::createFromFormat('Y-m-d H:i', $request->input('start_date') . ' ' . $request->input('start_time'));
        } catch (\Exception $e) {
            return redirect()->route('groups.calendarevents.create', $group)
                ->withErrors($e->getMessage() . '. Incorrect format in the start date, use yyyy-mm-dd hh:mm')
                ->withInput();
        }

        try {
            if ($request->input('stop_date')) {
                if ($request->input('stop_time')) {
                    $calendarevent->stop = Carbon::createFromFormat('Y-m-d H:i', $request->input('stop_date') . ' ' . $request->input('stop_time'));
                } else { // asssume event will stop on stop_date and start_time
                    $calendarevent->stop = Carbon::createFromFormat('Y-m-d H:i', $request->input('stop_date') . ' ' . $request->input('start_time'));
                }
            } else {
                if ($request->input('stop_time')) { // asssume event will stop on start_date and stop_time
                    $calendarevent->stop = Carbon::createFromFormat('Y-m-d H:i', $request->input('start_date') . ' ' . $request->input('stop_time'));
                } else { // asssume event has unknown duration and store start_date and start_time
                    $calendarevent->stop = Carbon::createFromFormat('Y-m-d H:i', $request->input('start_date') . ' ' . $request->input('start_time'));
                }
            }
        } catch (\Exception $e) {
            return redirect()->route('groups.calendarevents.create', $group)
                ->withErrors($e->getMessage() . '. Incorrect format in the stop date, use yyyy-mm-dd hh:mm')
                ->withInput();
        }

        try {
            $calendarevent->registration_closes_at = $request->date('registration_closes_at');
        } catch (\Exception $e) {
            return redirect()->route('groups.calendarevents.create', $group)
                ->withErrors($e->getMessage() . '. Incorrect format in the registration closes at date, use date only')
                ->withInput();
        }

        if ($calendarevent->start > $calendarevent->stop) {
            return redirect()->route('groups.calendarevents.create', $group)
                ->withErrors(trans('Start date cannot be after end date'))
                ->withInput();
        }

        if ($request->has('listed_location')) {
            foreach ($this->getListedLocations($group) as $key => $location) {
                if ($key == $request->input('listed_location')) {
                    $calendarevent->location = $group->getNamedLocations()[$key];
                }
            }
        } elseif ($request->has('location')) {
            // Validate input
            try {
                $calendarevent->location = $request->input('location');
            } catch (\Exception $e) {
                return redirect()->route('groups.calendarevents.create', $group)
                    ->withErrors($e->getMessage() . '. Incorrect location')
                    ->withInput();
            }

            // Geocode
            if (!$calendarevent->geocode()) {
                flash(trans('Location cannot be geocoded'));
            } else {
                flash(trans('Resource geocoded successfully'));
            }
        }

        $calendarevent->user()->associate($request->user());

        // handle visibility
        if ($request->has('visibility')) {
            $calendarevent->makePublic();
        } else {
            $calendarevent->makePrivate();
        }

        if (!$group->calendarevents()->save($calendarevent)) {
            // Oops.
            return redirect()->route('groups.calendarevents.create', $group)
                ->withErrors($calendarevent->getErrors())
                ->withInput();
        }

        // handle tags
        if ($request->input('tags')) {
            $calendarevent->tag($request->input('tags'));
        }


        // handle cover
        if ($request->hasFile('cover')) {
            if ($calendarevent->setCoverFromRequest($request)) {
                flash(trans('Cover added successfully'));
            } else {
                warning(trans('Could not handle cover image. Is it an image file (png, jpeg,...  ?)'));
            }
        }



        // update activity timestamp on parent items
        $group->touch();
        Auth::user()->touch();

        flash(trans('Resource created successfully'));



        // return to previous url if it is set in the create form
        if (request()->input('context') === 'group') {
            return redirect()->route('groups.calendarevents.index', $group);
        } else {
            return redirect()->route('calendar');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show(Group $group, CalendarEvent $calendarevent)
    {
        $this->authorize('view', $calendarevent);

        return view('calendarevents.show')
            ->with('title', $group->name . ' - ' . $calendarevent->name)
            ->with('calendarevent', $calendarevent)
            ->with('model', $calendarevent)
            ->with('group', $group)
            ->with('tab', 'calendarevents');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit(Request $request, Group $group, CalendarEvent $calendarevent)
    {
        $this->authorize('update', $calendarevent);

        $listed_location = "other";
        foreach ($group->getNamedLocations() as $key => $location) {
            if ($calendarevent->location == $location) {
                $listed_location = $key;
            }
        }

        return view('calendarevents.edit')
            ->with('calendarevent', $calendarevent)
            ->with('model', $calendarevent)
            ->with('group', $group)
            ->with('allowedTags', $calendarevent->getAllowedTags())
            ->with('newTagsAllowed', $calendarevent->areNewTagsAllowed())
            ->with('selectedTags', $calendarevent->getSelectedTags())
            ->with('listedLocation', $listed_location)
            ->with('listedLocations', $this->getListedLocations($group))
            ->with('tab', 'calendarevents');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     *
     * @return Response
     */
    public function update(Request $request, Group $group, CalendarEvent $calendarevent)
    {
        $this->authorize('update', $calendarevent);

        $calendarevent->name = $request->input('name');
        $calendarevent->body = $request->input('body');

        $calendarevent->start = Carbon::createFromFormat('Y-m-d H:i', $request->input('start_date') . ' ' . $request->input('start_time'));

        if ($request->has('stop_date') && $request->input('stop_date') != '') {
            $calendarevent->stop = Carbon::createFromFormat('Y-m-d H:i', $request->input('stop_date') . ' ' . $request->input('stop_time'));
        } else {
            $calendarevent->stop = Carbon::createFromFormat('Y-m-d H:i', $request->input('start_date') . ' ' . $request->input('stop_time'));
        }


        try {
            $calendarevent->registration_closes_at = $request->date('registration_closes_at');
        } catch (\Exception $e) {
            return redirect()->route('groups.calendarevents.create', $group)
                ->withErrors($e->getMessage() . '. Incorrect format in the registration closes at date, use yyyy-mm-dd hh:mm')
                ->withInput();
        }

        // handle location
        $old_location = $calendarevent->location;
        $listed_location = $request->input('listed_location');
        if ($listed_location == 'other') {
            $listed_location = "";
        }
        if ($listed_location) {
            foreach ($this->getListedLocations($group) as $key => $location) {
                if ($key == $listed_location) {
                    $calendarevent->location = $group->getNamedLocations()[$key];
                }
            }
        } elseif ($request->has('location')) {
            // Validate input
            try {
                $calendarevent->location = $request->input('location');
            } catch (\Exception $e) {
                return redirect()->route('groups.calendarevents.create', $calendarevent)
                    ->withErrors($e->getMessage() . '. Incorrect location')
                    ->withInput();
            }
        }

        // Geocode
        if ($calendarevent->location <> $old_location) {
            if (!$calendarevent->geocode()) {
                flash(trans('Location cannot be geocoded'));
            } else {
                flash(trans('Resource geocoded successfully'));
            }
        }

        // handle tags
        if ($request->input('tags')) {
            $calendarevent->tag($request->input('tags'));
        } else {
            $calendarevent->detag();
        }

        // handle visibility
        if ($request->has('visibility')) {
            $calendarevent->makePublic();
        } else {
            $calendarevent->makePrivate();
        }

        // handle cover
        if ($request->hasFile('cover')) {
            if ($calendarevent->setCoverFromRequest($request)) {
                flash(trans('Cover image has been updated, please reload to see the new cover'));
            } else {
                flash(trans('Error adding a new cover'));
            }
        } else {
            flash('no cover');
        }

        if ($calendarevent->isInvalid()) {
            // Oops.
            return redirect()->route('groups.calendarevents.create', $group)
                ->withErrors($calendarevent->getErrors())
                ->withInput();
        }

        $calendarevent->save();

        return redirect()->route('groups.calendarevents.show', [$calendarevent->group, $calendarevent]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function destroyConfirm(Request $request, Group $group, CalendarEvent $calendarevent)
    {
        $this->authorize('delete', $calendarevent);

        if (Gate::allows('delete', $calendarevent)) {
            return view('calendarevents.delete')
                ->with('calendarevent', $calendarevent)
                ->with('group', $group)
                ->with('tab', 'discussions');
        } else {
            abort(403);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Group $group, CalendarEvent $calendarevent)
    {
        $this->authorize('delete', $calendarevent);
        $calendarevent->delete();
        flash(trans('Resource deleted successfully'));

        return redirect()->route('groups.calendarevents.index', $group);
    }

    /**
     * Show the revision history of the discussion.
     */
    public function history(Group $group, CalendarEvent $calendarevent)
    {
        $this->authorize('history', $calendarevent);

        return view('calendarevents.history')
            ->with('group', $group)
            ->with('calendarevent', $calendarevent)
            ->with('tab', 'calendarevent');
    }
}
