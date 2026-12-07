<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius
{
    public const KM_10_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius = 'KM_10';
    public const KM_12_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius = 'KM_12';
    public const KM_15_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius = 'KM_15';
    public const KM_20_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius = 'KM_20';
    public const KM_25_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius = 'KM_25';
    public const KM_30_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius = 'KM_30';
    public const KM_6_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius = 'KM_6';
    public const KM_8_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius = 'KM_8';

    public const ALLOWED_VALUES = [
        self::KM_10_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius,
        self::KM_12_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius,
        self::KM_15_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius,
        self::KM_20_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius,
        self::KM_25_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius,
        self::KM_30_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius,
        self::KM_6_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius,
        self::KM_8_LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectUpdateV30AudiencePoiAroundPoiAroundRadius', $value));
        }
        return (string) $value;
    }
}
