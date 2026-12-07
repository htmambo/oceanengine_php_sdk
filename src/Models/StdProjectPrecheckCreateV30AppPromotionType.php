<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AppPromotionType
{
    public const DOWNLOAD_StdProjectPrecheckCreateV30AppPromotionType = 'DOWNLOAD';
    public const LAUNCH_StdProjectPrecheckCreateV30AppPromotionType = 'LAUNCH';
    public const RESERVE_StdProjectPrecheckCreateV30AppPromotionType = 'RESERVE';

    public const ALLOWED_VALUES = [
        self::DOWNLOAD_StdProjectPrecheckCreateV30AppPromotionType,
        self::LAUNCH_StdProjectPrecheckCreateV30AppPromotionType,
        self::RESERVE_StdProjectPrecheckCreateV30AppPromotionType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AppPromotionType', $value));
        }
        return (string) $value;
    }
}
