<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AutoExtendTraffic
{
    public const ON_StdProjectPrecheckCreateV30AutoExtendTraffic = 'ON';
    public const OFF_StdProjectPrecheckCreateV30AutoExtendTraffic = 'OFF';

    public const ALLOWED_VALUES = [
        self::ON_StdProjectPrecheckCreateV30AutoExtendTraffic,
        self::OFF_StdProjectPrecheckCreateV30AutoExtendTraffic,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AutoExtendTraffic', $value));
        }
        return (string) $value;
    }
}
