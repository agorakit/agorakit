<?php

declare(strict_types=1);

namespace App\Enums;

enum ContentStatus: int
{
    case NORMAL = 0;
    case PINNED = 10;
    case ARCHIVED = -10;

    public function isNormal(): bool
    {
        return $this === self::NORMAL;
    }

    public function isPinned(): bool
    {
        return $this === self::PINNED;
    }

    public function isArchived(): bool
    {
        return $this === self::ARCHIVED;
    }

    /**
     * Default status
     */
    public static function default(): self
    {
        return self::NORMAL;
    }

    /**
     * Convert int to status and raises error when invalid
     */
    public static function fromInt(int $value): self
    {
        return self::tryFrom($value)
            ?? throw new \InvalidArgumentException("Invalid content status : $value");
    }
}
