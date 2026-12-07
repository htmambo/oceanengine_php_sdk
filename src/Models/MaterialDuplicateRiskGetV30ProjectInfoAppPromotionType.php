<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class MaterialDuplicateRiskGetV30ProjectInfoAppPromotionType
{
    public const DOWNLOAD_MaterialDuplicateRiskGetV30ProjectInfoAppPromotionType = 'DOWNLOAD';
    public const LAUNCH_MaterialDuplicateRiskGetV30ProjectInfoAppPromotionType = 'LAUNCH';
    public const RESERVE_MaterialDuplicateRiskGetV30ProjectInfoAppPromotionType = 'RESERVE';

    public const ALLOWED_VALUES = [
        self::DOWNLOAD_MaterialDuplicateRiskGetV30ProjectInfoAppPromotionType,
        self::LAUNCH_MaterialDuplicateRiskGetV30ProjectInfoAppPromotionType,
        self::RESERVE_MaterialDuplicateRiskGetV30ProjectInfoAppPromotionType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum MaterialDuplicateRiskGetV30ProjectInfoAppPromotionType', $value));
        }
        return (string) $value;
    }
}
