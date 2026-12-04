<?php

namespace App\Http\Controllers;

class UndoController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * List all actions that can be undoed (undeleted for now).
     */
    public function index()
    {
        // list all instances that have been deleted
        $groups = \App\Group::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();

        $discussions = \App\Discussion::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->with('group', 'user')
            ->get();

        $comments = \App\Comment::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->get();

        $files = \App\File::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->with('group', 'user')
            ->get();

        $calendarevents = \App\CalendarEvent::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->with('group', 'user')
            ->get();

        return view('admin.undo.index')
            ->with('groups', $groups)
            ->with('discussions', $discussions)
            ->with('comments', $comments)
            ->with('files', $files)
            ->with('calendarevents', $calendarevents);
    }

    public function restore($type, $id)
    {
        if ($type == 'group') {
            $group = \App\Group::withTrashed()->find($id);
            if ($group->trashed()) {
                $group->restore();

                return redirect()->route('groups.show', $group);
            } else {
                abort(404, 'Group is not trashed, cannot restore');
            }
        }

        if ($type == 'discussion') {
            $discussion = \App\Discussion::withTrashed()->find($id);
            if ($discussion->trashed()) {
                $group = $discussion->group()->withTrashed()->first();
                // if the group the discussion belongs to is trashed, warn the user
                if ($group->trashed()) {
                    $group->restore();
                }
                $discussion->timestamps = false;
                $discussion->restore();

                return redirect()->route('groups.discussions.show', [$discussion->group, $discussion]);
            } else {
                abort(404, 'Discussion is not trashed, cannot restore');
            }
        }

        if ($type == 'comment') {
            $comment = \App\Comment::withTrashed()->find($id);
            if ($comment->trashed()) {
                $comment->restore();

                return redirect()->route('groups.discussions.show', [$comment->discussion->group, $comment->discussion]);
            } else {
                abort(404, 'comment is not trashed, cannot restore');
            }
        }

        if ($type == 'file') {
            $file = \App\File::withTrashed()->find($id);
            if ($file->trashed()) {
                $group = $file->group()->withTrashed()->first();
                // if the group the discussion belongs to is trashed, warn the user
                if ($group->trashed()) {
                    $group->restore();
                }

                $file->timestamps = false;
                $file->restore();

                return redirect()->route('groups.files.show', [$file->group, $file]);
            } else {
                abort(404, 'file is not trashed, cannot restore');
            }
        }

        if ($type == 'calendarevent') {
            $calendarevent = \App\CalendarEvent::withTrashed()->find($id);
            if ($calendarevent->trashed()) {
                $group = $calendarevent->group()->withTrashed()->first();
                // if the group the discussion belongs to is trashed, warn the user
                if ($group->trashed()) {
                    $group->restore();
                }

                $calendarevent->timestamps = false;
                $calendarevent->restore();

                return redirect()->route('groups.calendarevents.show', [$calendarevent->group, $calendarevent]);
            } else {
                abort(404, 'event is not trashed, cannot restore');
            }
        }

        abort(404, 'Unknown model type');
    }
}
