<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30DeliveryMode
{
    public const PROCEDURAL_StdProjectPrecheckCreateV30DeliveryMode = 'PROCEDURAL';

    public const ALLOWED_VALUES = [
        self::PROCEDURAL_StdProjectPrecheckCreateV30DeliveryMode,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30DeliveryMode', $value));
        }
        return (string) $value;
    }
}
