<?php

namespace App\Listeners;

use App\Events\ContentCreated;
use Notification;
use App\Comment;
use App\User;
use App\Discussion;
use Auth;

class NotifyInstantly
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param ContentCreated $calendarevent
     *
     * @return void
     */
    public function handle(ContentCreated $calendarevent)
    {
        // Comments
        if ($calendarevent->model instanceof Comment) {
            $comment = $calendarevent->model;

            // get a list of users that must be notified instantly
            $users = $comment->discussion->group->users()
                ->where('notification_interval', 1)
                ->when(Auth::id(), function ($query, $userId) {
                    return $query->where('users.id', '<>', $userId);
                })
                ->get();


            foreach ($users as $user) {
                Notification::send($user, new \App\Notifications\CommentCreated($comment, Auth::user()));
            }
        }

        // Comments
        if ($calendarevent->model instanceof Discussion) {
            $discussion = $calendarevent->model;

            // get a list of users that must be notified instantly
            $users = $discussion->group->users()
                ->where('notification_interval', 1)
                ->when(Auth::id(), function ($query, $userId) {
                    return $query->where('users.id', '<>', $userId);
                })
                ->get();

            foreach ($users as $user) {
                Notification::send($user, new \App\Notifications\DiscussionCreated($discussion, Auth::user()));
            }
        }
    }
}
