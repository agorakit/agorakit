<?php

declare(strict_types=1);

namespace App\Enums;

enum MembershipLevel: int
{
    // Membership levels
    case ADMIN = 100; // group admin
    case MEMBER = 20; // active member
    case CANDIDATE = 10; // member asked to be part of the group, but it has not been confirmed yet
    case INVITED = 0;  // member invited by a group admin
    case UNREGISTERED = -10; // user left the group
    case DECLINED = -15;  // user did not accept an invitation
    case REMOVED = -20; // removed by admin for another reason
    case BLACKLISTED = -30; // member is blacklisted and cannot join the group again (not yet in use)

    /**
     * Convert from int and raises error when invalid
     */
    public static function fromInt(int $value): self
    {
        return self::tryFrom($value)
            ?? throw new \InvalidArgumentException("Invalid membership level : $value");
    }

    /**
     * Returns a human-friendly display name for each status.
     */
    public function label(): string
    {
        return match ($this) {
            self::ADMIN    => trans('administrator'),
            self::MEMBER => trans('member'),
            self::CANDIDATE    => trans('candidate'),
            self::INVITED    => trans('invited'),
            self::DECLINED    => trans('declined'),
            self::UNREGISTERED    => trans('unregistered'),
            self::REMOVED    => trans('removed'),
            self::BLACKLISTED    => trans('blacklisted'),
        };
    }

    /**
     * Returns a human-friendly information for each status.
     */
    public function info(): string
    {
        return match ($this) {
            self::ADMIN    => trans('This member is admin of the group and manages it'),
            self::MEMBER => trans('Regular member of the group'),
            self::CANDIDATE    => trans('This user asked to be part of the group but has not yet been accepted'),
            self::INVITED    => trans('This user has been invited to the group but did not accept yet'),
            self::DECLINED    => trans('This member declined the invitagion the group'),
            self::UNREGISTERED    => trans('This member left the group'),
            self::REMOVED    => trans('This member has been removed from the group'),
            self::BLACKLISTED    => trans('This member has been blacklisted'),
        };
    }
}
