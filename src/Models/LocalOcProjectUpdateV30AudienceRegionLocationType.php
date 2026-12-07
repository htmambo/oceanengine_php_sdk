<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectUpdateV30AudienceRegionLocationType
{
    public const ALL_LocalOcProjectUpdateV30AudienceRegionLocationType = 'ALL';
    public const CURRENT_LocalOcProjectUpdateV30AudienceRegionLocationType = 'CURRENT';
    public const HOME_LocalOcProjectUpdateV30AudienceRegionLocationType = 'HOME';
    public const TRAVEL_LocalOcProjectUpdateV30AudienceRegionLocationType = 'TRAVEL';

    public const ALLOWED_VALUES = [
        self::ALL_LocalOcProjectUpdateV30AudienceRegionLocationType,
        self::CURRENT_LocalOcProjectUpdateV30AudienceRegionLocationType,
        self::HOME_LocalOcProjectUpdateV30AudienceRegionLocationType,
        self::TRAVEL_LocalOcProjectUpdateV30AudienceRegionLocationType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectUpdateV30AudienceRegionLocationType', $value));
        }
        return (string) $value;
    }
}
