<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class MaterialDuplicateRiskGetV30ProjectInfoBidType
{
    public const CUSTOM_MaterialDuplicateRiskGetV30ProjectInfoBidType = 'CUSTOM';
    public const NO_BID_MaterialDuplicateRiskGetV30ProjectInfoBidType = 'NO_BID';

    public const ALLOWED_VALUES = [
        self::CUSTOM_MaterialDuplicateRiskGetV30ProjectInfoBidType,
        self::NO_BID_MaterialDuplicateRiskGetV30ProjectInfoBidType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum MaterialDuplicateRiskGetV30ProjectInfoBidType', $value));
        }
        return (string) $value;
    }
}
