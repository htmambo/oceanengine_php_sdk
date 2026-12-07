<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceHideIfConverted
{
    public const ADVERTISER_StdProjectPrecheckCreateV30AudienceHideIfConverted = 'ADVERTISER';
    public const APP_StdProjectPrecheckCreateV30AudienceHideIfConverted = 'APP';
    public const CUSTOMER_StdProjectPrecheckCreateV30AudienceHideIfConverted = 'CUSTOMER';
    public const GLOBAL_APP_StdProjectPrecheckCreateV30AudienceHideIfConverted = 'GLOBAL_APP';
    public const NO_EXCLUDE_StdProjectPrecheckCreateV30AudienceHideIfConverted = 'NO_EXCLUDE';
    public const ORGANIZATION_StdProjectPrecheckCreateV30AudienceHideIfConverted = 'ORGANIZATION';
    public const PROJECT_StdProjectPrecheckCreateV30AudienceHideIfConverted = 'PROJECT';
    public const PROMOTION_StdProjectPrecheckCreateV30AudienceHideIfConverted = 'PROMOTION';

    public const ALLOWED_VALUES = [
        self::ADVERTISER_StdProjectPrecheckCreateV30AudienceHideIfConverted,
        self::APP_StdProjectPrecheckCreateV30AudienceHideIfConverted,
        self::CUSTOMER_StdProjectPrecheckCreateV30AudienceHideIfConverted,
        self::GLOBAL_APP_StdProjectPrecheckCreateV30AudienceHideIfConverted,
        self::NO_EXCLUDE_StdProjectPrecheckCreateV30AudienceHideIfConverted,
        self::ORGANIZATION_StdProjectPrecheckCreateV30AudienceHideIfConverted,
        self::PROJECT_StdProjectPrecheckCreateV30AudienceHideIfConverted,
        self::PROMOTION_StdProjectPrecheckCreateV30AudienceHideIfConverted,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceHideIfConverted', $value));
        }
        return (string) $value;
    }
}
