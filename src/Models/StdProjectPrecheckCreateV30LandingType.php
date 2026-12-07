<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30LandingType
{
    public const APP_StdProjectPrecheckCreateV30LandingType = 'APP';
    public const DPA_StdProjectPrecheckCreateV30LandingType = 'DPA';
    public const LINK_StdProjectPrecheckCreateV30LandingType = 'LINK';
    public const MICRO_GAME_StdProjectPrecheckCreateV30LandingType = 'MICRO_GAME';
    public const QUICK_APP_StdProjectPrecheckCreateV30LandingType = 'QUICK_APP';
    public const SHOP_StdProjectPrecheckCreateV30LandingType = 'SHOP';

    public const ALLOWED_VALUES = [
        self::APP_StdProjectPrecheckCreateV30LandingType,
        self::DPA_StdProjectPrecheckCreateV30LandingType,
        self::LINK_StdProjectPrecheckCreateV30LandingType,
        self::MICRO_GAME_StdProjectPrecheckCreateV30LandingType,
        self::QUICK_APP_StdProjectPrecheckCreateV30LandingType,
        self::SHOP_StdProjectPrecheckCreateV30LandingType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30LandingType', $value));
        }
        return (string) $value;
    }
}
