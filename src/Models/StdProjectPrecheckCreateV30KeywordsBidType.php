<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30KeywordsBidType
{
    public const CUSTOM_StdProjectPrecheckCreateV30KeywordsBidType = 'CUSTOM';
    public const WITH_PROJECT_StdProjectPrecheckCreateV30KeywordsBidType = 'WITH_PROJECT';

    public const ALLOWED_VALUES = [
        self::CUSTOM_StdProjectPrecheckCreateV30KeywordsBidType,
        self::WITH_PROJECT_StdProjectPrecheckCreateV30KeywordsBidType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30KeywordsBidType', $value));
        }
        return (string) $value;
    }
}
