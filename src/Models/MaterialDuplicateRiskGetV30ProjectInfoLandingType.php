<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class MaterialDuplicateRiskGetV30ProjectInfoLandingType
{
    public const APP_MaterialDuplicateRiskGetV30ProjectInfoLandingType = 'APP';
    public const DPA_MaterialDuplicateRiskGetV30ProjectInfoLandingType = 'DPA';
    public const LINK_MaterialDuplicateRiskGetV30ProjectInfoLandingType = 'LINK';
    public const MICRO_GAME_MaterialDuplicateRiskGetV30ProjectInfoLandingType = 'MICRO_GAME';
    public const QUICK_APP_MaterialDuplicateRiskGetV30ProjectInfoLandingType = 'QUICK_APP';
    public const SHOP_MaterialDuplicateRiskGetV30ProjectInfoLandingType = 'SHOP';

    public const ALLOWED_VALUES = [
        self::APP_MaterialDuplicateRiskGetV30ProjectInfoLandingType,
        self::DPA_MaterialDuplicateRiskGetV30ProjectInfoLandingType,
        self::LINK_MaterialDuplicateRiskGetV30ProjectInfoLandingType,
        self::MICRO_GAME_MaterialDuplicateRiskGetV30ProjectInfoLandingType,
        self::QUICK_APP_MaterialDuplicateRiskGetV30ProjectInfoLandingType,
        self::SHOP_MaterialDuplicateRiskGetV30ProjectInfoLandingType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum MaterialDuplicateRiskGetV30ProjectInfoLandingType', $value));
        }
        return (string) $value;
    }
}
