<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectGetV30DataAudienceRegionLocationType
{
    public const ALL_LocalOcProjectGetV30DataAudienceRegionLocationType = 'ALL';
    public const CURRENT_LocalOcProjectGetV30DataAudienceRegionLocationType = 'CURRENT';
    public const HOME_LocalOcProjectGetV30DataAudienceRegionLocationType = 'HOME';
    public const TRAVEL_LocalOcProjectGetV30DataAudienceRegionLocationType = 'TRAVEL';

    public const ALLOWED_VALUES = [
        self::ALL_LocalOcProjectGetV30DataAudienceRegionLocationType,
        self::CURRENT_LocalOcProjectGetV30DataAudienceRegionLocationType,
        self::HOME_LocalOcProjectGetV30DataAudienceRegionLocationType,
        self::TRAVEL_LocalOcProjectGetV30DataAudienceRegionLocationType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectGetV30DataAudienceRegionLocationType', $value));
        }
        return (string) $value;
    }
}
