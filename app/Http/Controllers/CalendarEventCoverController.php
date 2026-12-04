<?php

namespace App\Http\Controllers;

use App\CalendarEvent;
use File;
use Image;

/*
Handle group cover image
*/

class CalendarEventCoverController extends Controller
{
    public function __construct()
    {
        $this->middleware('cache.headers:private,max-age=300;etag');
    }

    public function show(CalendarEvent $calendarevent, $size = 'medium')
    {
        $this->authorize('view', $calendarevent);
        if ($calendarevent->hasCover()) {
            return $calendarevent->getCover($size);
        } else {
            abort(404);
        }
    }
}
