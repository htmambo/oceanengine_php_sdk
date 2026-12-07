<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductSellingPointType
{
    public const CUSTOM_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductSellingPointType = 'CUSTOM';
    public const DPA_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductSellingPointType = 'DPA';

    public const ALLOWED_VALUES = [
        self::CUSTOM_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductSellingPointType,
        self::DPA_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductSellingPointType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductSellingPointType', $value));
        }
        return (string) $value;
    }
}
