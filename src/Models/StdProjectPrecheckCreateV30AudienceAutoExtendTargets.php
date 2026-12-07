<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceAutoExtendTargets
{
    public const AD_TAG_StdProjectPrecheckCreateV30AudienceAutoExtendTargets = 'AD_TAG';
    public const AGE_StdProjectPrecheckCreateV30AudienceAutoExtendTargets = 'AGE';
    public const CUSTOM_AUDIENCE_StdProjectPrecheckCreateV30AudienceAutoExtendTargets = 'CUSTOM_AUDIENCE';
    public const GENDER_StdProjectPrecheckCreateV30AudienceAutoExtendTargets = 'GENDER';
    public const INTEREST_ACTION_StdProjectPrecheckCreateV30AudienceAutoExtendTargets = 'INTEREST_ACTION';
    public const INTEREST_TAG_StdProjectPrecheckCreateV30AudienceAutoExtendTargets = 'INTEREST_TAG';
    public const REGION_StdProjectPrecheckCreateV30AudienceAutoExtendTargets = 'REGION';

    public const ALLOWED_VALUES = [
        self::AD_TAG_StdProjectPrecheckCreateV30AudienceAutoExtendTargets,
        self::AGE_StdProjectPrecheckCreateV30AudienceAutoExtendTargets,
        self::CUSTOM_AUDIENCE_StdProjectPrecheckCreateV30AudienceAutoExtendTargets,
        self::GENDER_StdProjectPrecheckCreateV30AudienceAutoExtendTargets,
        self::INTEREST_ACTION_StdProjectPrecheckCreateV30AudienceAutoExtendTargets,
        self::INTEREST_TAG_StdProjectPrecheckCreateV30AudienceAutoExtendTargets,
        self::REGION_StdProjectPrecheckCreateV30AudienceAutoExtendTargets,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceAutoExtendTargets', $value));
        }
        return (string) $value;
    }
}
