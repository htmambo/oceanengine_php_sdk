<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceDistrict
{
    public const BUSINESS_DISTRICT_StdProjectPrecheckCreateV30AudienceDistrict = 'BUSINESS_DISTRICT';
    public const NONE_StdProjectPrecheckCreateV30AudienceDistrict = 'NONE';
    public const OVERSEA_StdProjectPrecheckCreateV30AudienceDistrict = 'OVERSEA';
    public const REGION_StdProjectPrecheckCreateV30AudienceDistrict = 'REGION';

    public const ALLOWED_VALUES = [
        self::BUSINESS_DISTRICT_StdProjectPrecheckCreateV30AudienceDistrict,
        self::NONE_StdProjectPrecheckCreateV30AudienceDistrict,
        self::OVERSEA_StdProjectPrecheckCreateV30AudienceDistrict,
        self::REGION_StdProjectPrecheckCreateV30AudienceDistrict,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceDistrict', $value));
        }
        return (string) $value;
    }
}
