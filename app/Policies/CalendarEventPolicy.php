<?php

namespace App\Policies;

use App\CalendarEvent;
use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CalendarEventPolicy extends BasePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the event.
     *
     * @param \App\User   $user
     * @param \App\CalendarEvent $calendarevent
     *
     * @return mixed
     */
    public function view(?User $user, CalendarEvent $calendarevent)
    {
        if ($calendarevent->group->isOpen()) {
            return true;
        }

        if ($calendarevent->isPublic()) {
            return true;
        }

        if ($user) {
            return $user->isMemberOf($calendarevent->group);
        }
    }

    public function update(User $user, CalendarEvent $calendarevent)
    {
        if ($user->isAdminOf($calendarevent->group)) {
            return true;
        }

        return $user->id === $calendarevent->user_id;
    }

    public function delete(User $user, CalendarEvent $calendarevent)
    {
        if ($user->isAdminOf($calendarevent->group)) {
            return true;
        }

        return $user->id === $calendarevent->user_id;
    }

    public function history(?User $user, CalendarEvent $calendarevent)
    {
        if ($user) {
            return $user->isMemberOf($calendarevent->group);
        } else {
            return $calendarevent->group->isOpen();
        }
    }

    /**
     * Defines if a user can participate or not or maybe to an event
     */
    public function participate(User $user, CalendarEvent $calendarevent)
    {
        return $user->isMemberOf($calendarevent->group);
    }
}
