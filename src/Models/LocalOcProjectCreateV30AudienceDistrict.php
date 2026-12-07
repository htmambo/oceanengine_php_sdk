<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30AudienceDistrict
{
    public const ALL_LocalOcProjectCreateV30AudienceDistrict = 'ALL';
    public const LOCAL_LocalOcProjectCreateV30AudienceDistrict = 'LOCAL';
    public const POI_LocalOcProjectCreateV30AudienceDistrict = 'POI';
    public const REGION_LocalOcProjectCreateV30AudienceDistrict = 'REGION';

    public const ALLOWED_VALUES = [
        self::ALL_LocalOcProjectCreateV30AudienceDistrict,
        self::LOCAL_LocalOcProjectCreateV30AudienceDistrict,
        self::POI_LocalOcProjectCreateV30AudienceDistrict,
        self::REGION_LocalOcProjectCreateV30AudienceDistrict,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30AudienceDistrict', $value));
        }
        return (string) $value;
    }
}
