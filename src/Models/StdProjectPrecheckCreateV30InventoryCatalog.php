<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30InventoryCatalog
{
    public const MANUAL_StdProjectPrecheckCreateV30InventoryCatalog = 'MANUAL';
    public const UNIVERSAL_SMART_StdProjectPrecheckCreateV30InventoryCatalog = 'UNIVERSAL_SMART';

    public const ALLOWED_VALUES = [
        self::MANUAL_StdProjectPrecheckCreateV30InventoryCatalog,
        self::UNIVERSAL_SMART_StdProjectPrecheckCreateV30InventoryCatalog,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30InventoryCatalog', $value));
        }
        return (string) $value;
    }
}
