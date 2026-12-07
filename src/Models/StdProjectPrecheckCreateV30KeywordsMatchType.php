<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30KeywordsMatchType
{
    public const EXTENSIVE_StdProjectPrecheckCreateV30KeywordsMatchType = 'EXTENSIVE';
    public const PHRASE_StdProjectPrecheckCreateV30KeywordsMatchType = 'PHRASE';
    public const PRECISION_StdProjectPrecheckCreateV30KeywordsMatchType = 'PRECISION';

    public const ALLOWED_VALUES = [
        self::EXTENSIVE_StdProjectPrecheckCreateV30KeywordsMatchType,
        self::PHRASE_StdProjectPrecheckCreateV30KeywordsMatchType,
        self::PRECISION_StdProjectPrecheckCreateV30KeywordsMatchType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30KeywordsMatchType', $value));
        }
        return (string) $value;
    }
}
