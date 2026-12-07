<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30AdType
{
    public const GENERAL_LocalOcProjectCreateV30AdType = 'GENERAL';

    public const ALLOWED_VALUES = [
        self::GENERAL_LocalOcProjectCreateV30AdType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30AdType', $value));
        }
        return (string) $value;
    }
}
