<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30ProjectMaterialsOpenUrlType
{
    public const CUSTOM_StdProjectPrecheckCreateV30ProjectMaterialsOpenUrlType = 'CUSTOM';
    public const DPA_StdProjectPrecheckCreateV30ProjectMaterialsOpenUrlType = 'DPA';
    public const NONE_StdProjectPrecheckCreateV30ProjectMaterialsOpenUrlType = 'NONE';

    public const ALLOWED_VALUES = [
        self::CUSTOM_StdProjectPrecheckCreateV30ProjectMaterialsOpenUrlType,
        self::DPA_StdProjectPrecheckCreateV30ProjectMaterialsOpenUrlType,
        self::NONE_StdProjectPrecheckCreateV30ProjectMaterialsOpenUrlType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30ProjectMaterialsOpenUrlType', $value));
        }
        return (string) $value;
    }
}
