<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductNameType
{
    public const CUSTOM_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductNameType = 'CUSTOM';
    public const DPA_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductNameType = 'DPA';

    public const ALLOWED_VALUES = [
        self::CUSTOM_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductNameType,
        self::DPA_StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductNameType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30ProjectMaterialsProductInfoProductNameType', $value));
        }
        return (string) $value;
    }
}
