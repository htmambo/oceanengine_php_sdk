<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30AudienceRegionLocationType
{
    public const ALL_LocalOcProjectCreateV30AudienceRegionLocationType = 'ALL';
    public const CURRENT_LocalOcProjectCreateV30AudienceRegionLocationType = 'CURRENT';
    public const HOME_LocalOcProjectCreateV30AudienceRegionLocationType = 'HOME';
    public const TRAVEL_LocalOcProjectCreateV30AudienceRegionLocationType = 'TRAVEL';

    public const ALLOWED_VALUES = [
        self::ALL_LocalOcProjectCreateV30AudienceRegionLocationType,
        self::CURRENT_LocalOcProjectCreateV30AudienceRegionLocationType,
        self::HOME_LocalOcProjectCreateV30AudienceRegionLocationType,
        self::TRAVEL_LocalOcProjectCreateV30AudienceRegionLocationType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30AudienceRegionLocationType', $value));
        }
        return (string) $value;
    }
}
