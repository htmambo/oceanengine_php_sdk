<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class MaterialDuplicateRiskGetV30DataResultsDuplicateStatus
{
    public const UNKNOWN_MaterialDuplicateRiskGetV30DataResultsDuplicateStatus = 'UNKNOWN';
    public const NOT_HIT_MaterialDuplicateRiskGetV30DataResultsDuplicateStatus = 'NOT_HIT';
    public const DUPLICATE_RISK_MaterialDuplicateRiskGetV30DataResultsDuplicateStatus = 'DUPLICATE_RISK';
    public const SQUEEZED_MaterialDuplicateRiskGetV30DataResultsDuplicateStatus = 'SQUEEZED';

    public const ALLOWED_VALUES = [
        self::UNKNOWN_MaterialDuplicateRiskGetV30DataResultsDuplicateStatus,
        self::NOT_HIT_MaterialDuplicateRiskGetV30DataResultsDuplicateStatus,
        self::DUPLICATE_RISK_MaterialDuplicateRiskGetV30DataResultsDuplicateStatus,
        self::SQUEEZED_MaterialDuplicateRiskGetV30DataResultsDuplicateStatus,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum MaterialDuplicateRiskGetV30DataResultsDuplicateStatus', $value));
        }
        return (string) $value;
    }
}
