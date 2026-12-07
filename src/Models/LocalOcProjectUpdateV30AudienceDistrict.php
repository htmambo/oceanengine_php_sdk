<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectUpdateV30AudienceDistrict
{
    public const ALL_LocalOcProjectUpdateV30AudienceDistrict = 'ALL';
    public const LOCAL_LocalOcProjectUpdateV30AudienceDistrict = 'LOCAL';
    public const POI_LocalOcProjectUpdateV30AudienceDistrict = 'POI';
    public const REGION_LocalOcProjectUpdateV30AudienceDistrict = 'REGION';

    public const ALLOWED_VALUES = [
        self::ALL_LocalOcProjectUpdateV30AudienceDistrict,
        self::LOCAL_LocalOcProjectUpdateV30AudienceDistrict,
        self::POI_LocalOcProjectUpdateV30AudienceDistrict,
        self::REGION_LocalOcProjectUpdateV30AudienceDistrict,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectUpdateV30AudienceDistrict', $value));
        }
        return (string) $value;
    }
}
