<?php

namespace App\Http\Controllers;

use App\Group;
use App\Invite;
use App\Membership;
use App\Enums\MembershipLevel;
use App\User;
use Carbon\Carbon;
use Gate;
use Illuminate\Http\Request;

class GroupMembershipAdminController extends Controller
{
    /**
     * Show admin a form to edit a membership
     */
    public function edit(Request $request, Group $group, Membership $membership)
    {
        $this->authorize('edit', $membership);

        return view('membership.admin.edit')
            ->with('title', $group->name . ' - ' . trans('Settings'))
            ->with('tab', 'users')
            ->with('group', $group)
            ->with('interval', minutesToInterval($membership->notification_interval))
            ->with('membership', $membership);
    }

    /**
     * Store new settings from the membership form
     */
    public function update(Request $request, Group $group, Membership $membership)
    {
        if ($membership->group->id <> $group->id) {
            abort(500);
        }
        // authorize editing
        $this->authorize('edit', $membership);

        // if a membership level is defined, we need to check if the user is admin of the group to allow editing of membership levels
        if ($request->has('membership_level')) {
            $this->authorize('manage-membership', $membership->group);

            // handle the case an admin change his own level and is the only one admin of the group... yes it hapened...
            if ($membership->isAdmin() && $membership->group->admins->count() == 1 && $request->input('membership_level') < MembershipLevel::ADMIN) {
                flash('You cannot remove you as admin since you are the unique admin. Promote someone else as admin first.');

                return redirect()->back();
            }

            $membership->membership = $request->input('membership_level');
        }

        $membership->notification_interval = intervalToMinutes($request->input('notifications'));
        $membership->save();

        flash(trans('Settings updated'));
        return redirect()->route('groups.users.index', $membership->group);
    }
}
