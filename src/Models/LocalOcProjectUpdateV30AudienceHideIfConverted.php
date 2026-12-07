<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectUpdateV30AudienceHideIfConverted
{
    public const ADVERTISER_LocalOcProjectUpdateV30AudienceHideIfConverted = 'ADVERTISER';
    public const CUSTOMER_LocalOcProjectUpdateV30AudienceHideIfConverted = 'CUSTOMER';
    public const NO_EXCLUDE_LocalOcProjectUpdateV30AudienceHideIfConverted = 'NO_EXCLUDE';
    public const ORGANIZATION_LocalOcProjectUpdateV30AudienceHideIfConverted = 'ORGANIZATION';
    public const PROJECT_LocalOcProjectUpdateV30AudienceHideIfConverted = 'PROJECT';
    public const PROMOTION_LocalOcProjectUpdateV30AudienceHideIfConverted = 'PROMOTION';

    public const ALLOWED_VALUES = [
        self::ADVERTISER_LocalOcProjectUpdateV30AudienceHideIfConverted,
        self::CUSTOMER_LocalOcProjectUpdateV30AudienceHideIfConverted,
        self::NO_EXCLUDE_LocalOcProjectUpdateV30AudienceHideIfConverted,
        self::ORGANIZATION_LocalOcProjectUpdateV30AudienceHideIfConverted,
        self::PROJECT_LocalOcProjectUpdateV30AudienceHideIfConverted,
        self::PROMOTION_LocalOcProjectUpdateV30AudienceHideIfConverted,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectUpdateV30AudienceHideIfConverted', $value));
        }
        return (string) $value;
    }
}
