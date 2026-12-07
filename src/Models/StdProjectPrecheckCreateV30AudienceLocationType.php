<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceLocationType
{
    public const ALL_StdProjectPrecheckCreateV30AudienceLocationType = 'ALL';
    public const CURRENT_StdProjectPrecheckCreateV30AudienceLocationType = 'CURRENT';
    public const HOME_StdProjectPrecheckCreateV30AudienceLocationType = 'HOME';
    public const TRAVEL_StdProjectPrecheckCreateV30AudienceLocationType = 'TRAVEL';

    public const ALLOWED_VALUES = [
        self::ALL_StdProjectPrecheckCreateV30AudienceLocationType,
        self::CURRENT_StdProjectPrecheckCreateV30AudienceLocationType,
        self::HOME_StdProjectPrecheckCreateV30AudienceLocationType,
        self::TRAVEL_StdProjectPrecheckCreateV30AudienceLocationType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceLocationType', $value));
        }
        return (string) $value;
    }
}
