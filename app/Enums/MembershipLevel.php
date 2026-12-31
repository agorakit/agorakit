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
}
