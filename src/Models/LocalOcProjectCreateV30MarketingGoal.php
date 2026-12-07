<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30MarketingGoal
{
    public const LIVE_LocalOcProjectCreateV30MarketingGoal = 'LIVE';
    public const VIDEO_IMAGE_LocalOcProjectCreateV30MarketingGoal = 'VIDEO_IMAGE';

    public const ALLOWED_VALUES = [
        self::LIVE_LocalOcProjectCreateV30MarketingGoal,
        self::VIDEO_IMAGE_LocalOcProjectCreateV30MarketingGoal,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30MarketingGoal', $value));
        }
        return (string) $value;
    }
}
