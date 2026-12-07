<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceHideIfExists
{
    public const FILTER_StdProjectPrecheckCreateV30AudienceHideIfExists = 'FILTER';
    public const TARGETING_StdProjectPrecheckCreateV30AudienceHideIfExists = 'TARGETING';
    public const UNLIMITED_StdProjectPrecheckCreateV30AudienceHideIfExists = 'UNLIMITED';

    public const ALLOWED_VALUES = [
        self::FILTER_StdProjectPrecheckCreateV30AudienceHideIfExists,
        self::TARGETING_StdProjectPrecheckCreateV30AudienceHideIfExists,
        self::UNLIMITED_StdProjectPrecheckCreateV30AudienceHideIfExists,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceHideIfExists', $value));
        }
        return (string) $value;
    }
}
