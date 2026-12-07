<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceInterestActionMode
{
    public const CUSTOM_StdProjectPrecheckCreateV30AudienceInterestActionMode = 'CUSTOM';
    public const RECOMMEND_StdProjectPrecheckCreateV30AudienceInterestActionMode = 'RECOMMEND';
    public const UNLIMITED_StdProjectPrecheckCreateV30AudienceInterestActionMode = 'UNLIMITED';

    public const ALLOWED_VALUES = [
        self::CUSTOM_StdProjectPrecheckCreateV30AudienceInterestActionMode,
        self::RECOMMEND_StdProjectPrecheckCreateV30AudienceInterestActionMode,
        self::UNLIMITED_StdProjectPrecheckCreateV30AudienceInterestActionMode,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceInterestActionMode', $value));
        }
        return (string) $value;
    }
}
