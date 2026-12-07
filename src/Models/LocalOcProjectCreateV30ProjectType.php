<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30ProjectType
{
    public const OC_PROJECT_LocalOcProjectCreateV30ProjectType = 'OC_PROJECT';
    public const STD_PROJECT_LocalOcProjectCreateV30ProjectType = 'STD_PROJECT';

    public const ALLOWED_VALUES = [
        self::OC_PROJECT_LocalOcProjectCreateV30ProjectType,
        self::STD_PROJECT_LocalOcProjectCreateV30ProjectType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30ProjectType', $value));
        }
        return (string) $value;
    }
}
