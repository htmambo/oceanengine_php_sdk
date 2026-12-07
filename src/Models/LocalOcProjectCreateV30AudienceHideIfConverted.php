<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30AudienceHideIfConverted
{
    public const ADVERTISER_LocalOcProjectCreateV30AudienceHideIfConverted = 'ADVERTISER';
    public const CUSTOMER_LocalOcProjectCreateV30AudienceHideIfConverted = 'CUSTOMER';
    public const NO_EXCLUDE_LocalOcProjectCreateV30AudienceHideIfConverted = 'NO_EXCLUDE';
    public const ORGANIZATION_LocalOcProjectCreateV30AudienceHideIfConverted = 'ORGANIZATION';
    public const PROJECT_LocalOcProjectCreateV30AudienceHideIfConverted = 'PROJECT';
    public const PROMOTION_LocalOcProjectCreateV30AudienceHideIfConverted = 'PROMOTION';

    public const ALLOWED_VALUES = [
        self::ADVERTISER_LocalOcProjectCreateV30AudienceHideIfConverted,
        self::CUSTOMER_LocalOcProjectCreateV30AudienceHideIfConverted,
        self::NO_EXCLUDE_LocalOcProjectCreateV30AudienceHideIfConverted,
        self::ORGANIZATION_LocalOcProjectCreateV30AudienceHideIfConverted,
        self::PROJECT_LocalOcProjectCreateV30AudienceHideIfConverted,
        self::PROMOTION_LocalOcProjectCreateV30AudienceHideIfConverted,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30AudienceHideIfConverted', $value));
        }
        return (string) $value;
    }
}
