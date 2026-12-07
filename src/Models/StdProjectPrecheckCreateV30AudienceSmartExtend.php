<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceSmartExtend
{
    public const OFF_StdProjectPrecheckCreateV30AudienceSmartExtend = 'OFF';
    public const ON_StdProjectPrecheckCreateV30AudienceSmartExtend = 'ON';

    public const ALLOWED_VALUES = [
        self::OFF_StdProjectPrecheckCreateV30AudienceSmartExtend,
        self::ON_StdProjectPrecheckCreateV30AudienceSmartExtend,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceSmartExtend', $value));
        }
        return (string) $value;
    }
}
