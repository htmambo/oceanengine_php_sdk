<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductImageType
{
    public const CUSTOM_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductImageType = 'CUSTOM';
    public const DPA_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductImageType = 'DPA';

    public const ALLOWED_VALUES = [
        self::CUSTOM_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductImageType,
        self::DPA_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductImageType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductImageType', $value));
        }
        return (string) $value;
    }
}
