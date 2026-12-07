<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class MaterialDuplicateRiskGetV30ProjectInfoAdType
{
    public const ALL_MaterialDuplicateRiskGetV30ProjectInfoAdType = 'ALL';
    public const SEARCH_MaterialDuplicateRiskGetV30ProjectInfoAdType = 'SEARCH';

    public const ALLOWED_VALUES = [
        self::ALL_MaterialDuplicateRiskGetV30ProjectInfoAdType,
        self::SEARCH_MaterialDuplicateRiskGetV30ProjectInfoAdType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum MaterialDuplicateRiskGetV30ProjectInfoAdType', $value));
        }
        return (string) $value;
    }
}
