<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30SearchContinueDelivery
{
    public const OFF_StdProjectPrecheckCreateV30SearchContinueDelivery = 'OFF';
    public const ON_StdProjectPrecheckCreateV30SearchContinueDelivery = 'ON';

    public const ALLOWED_VALUES = [
        self::OFF_StdProjectPrecheckCreateV30SearchContinueDelivery,
        self::ON_StdProjectPrecheckCreateV30SearchContinueDelivery,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30SearchContinueDelivery', $value));
        }
        return (string) $value;
    }
}
