<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30UnionVideoType
{
    public const ORIGINAL_VIDEO_StdProjectPrecheckCreateV30UnionVideoType = 'ORIGINAL_VIDEO';
    public const REWARDED_VIDEO_StdProjectPrecheckCreateV30UnionVideoType = 'REWARDED_VIDEO';
    public const SPLASH_VIDEO_StdProjectPrecheckCreateV30UnionVideoType = 'SPLASH_VIDEO';

    public const ALLOWED_VALUES = [
        self::ORIGINAL_VIDEO_StdProjectPrecheckCreateV30UnionVideoType,
        self::REWARDED_VIDEO_StdProjectPrecheckCreateV30UnionVideoType,
        self::SPLASH_VIDEO_StdProjectPrecheckCreateV30UnionVideoType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30UnionVideoType', $value));
        }
        return (string) $value;
    }
}
