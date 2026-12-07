<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30NativeType
{
    public const ACCOUNT_StdProjectPrecheckCreateV30NativeType = 'ACCOUNT';
    public const AWEME_StdProjectPrecheckCreateV30NativeType = 'AWEME';

    public const ALLOWED_VALUES = [
        self::ACCOUNT_StdProjectPrecheckCreateV30NativeType,
        self::AWEME_StdProjectPrecheckCreateV30NativeType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30NativeType', $value));
        }
        return (string) $value;
    }
}
