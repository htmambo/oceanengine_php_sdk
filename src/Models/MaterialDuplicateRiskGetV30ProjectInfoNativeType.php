<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class MaterialDuplicateRiskGetV30ProjectInfoNativeType
{
    public const ACCOUNT_MaterialDuplicateRiskGetV30ProjectInfoNativeType = 'ACCOUNT';
    public const AWEME_MaterialDuplicateRiskGetV30ProjectInfoNativeType = 'AWEME';

    public const ALLOWED_VALUES = [
        self::ACCOUNT_MaterialDuplicateRiskGetV30ProjectInfoNativeType,
        self::AWEME_MaterialDuplicateRiskGetV30ProjectInfoNativeType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum MaterialDuplicateRiskGetV30ProjectInfoNativeType', $value));
        }
        return (string) $value;
    }
}
