<?php

declare(strict_types=1);

namespace App\Enums;

enum ContentVisibility: int
{
    case INHERITED = 0;
    case PUBLIC = 10;
    case PRIVATE = -10;

    public function isInherited(): bool
    {
        return $this === self::INHERITED;
    }

    public function isPublic(): bool
    {
        return $this === self::PUBLIC;
    }

    public function isPrivate(): bool
    {
        return $this === self::PRIVATE;
    }

    /**
     * Default visibility
     */
    public static function default(): self
    {
        return self::INHERITED;
    }

    /**
     * Convert int to visibility and raises error when invalid
     */
    public static function fromInt(int $value): self
    {
        return self::tryFrom($value)
            ?? throw new \InvalidArgumentException("Invalid visibility : $value");
    }
}
