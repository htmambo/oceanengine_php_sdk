<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceDpaRtaRecommendType
{
    public const MORE_StdProjectPrecheckCreateV30AudienceDpaRtaRecommendType = 'MORE';
    public const ONLY_StdProjectPrecheckCreateV30AudienceDpaRtaRecommendType = 'ONLY';

    public const ALLOWED_VALUES = [
        self::MORE_StdProjectPrecheckCreateV30AudienceDpaRtaRecommendType,
        self::ONLY_StdProjectPrecheckCreateV30AudienceDpaRtaRecommendType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceDpaRtaRecommendType', $value));
        }
        return (string) $value;
    }
}
