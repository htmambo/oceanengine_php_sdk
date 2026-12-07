<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceType
{
    public const UNLIMITED_StdProjectPrecheckCreateV30AudienceType = 'UNLIMITED';
    public const CUSTOM_StdProjectPrecheckCreateV30AudienceType = 'CUSTOM';

    public const ALLOWED_VALUES = [
        self::UNLIMITED_StdProjectPrecheckCreateV30AudienceType,
        self::CUSTOM_StdProjectPrecheckCreateV30AudienceType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceType', $value));
        }
        return (string) $value;
    }
}
