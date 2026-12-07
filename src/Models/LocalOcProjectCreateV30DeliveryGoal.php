<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30DeliveryGoal
{
    public const POI_LocalOcProjectCreateV30DeliveryGoal = 'POI';
    public const PRODUCT_LocalOcProjectCreateV30DeliveryGoal = 'PRODUCT';

    public const ALLOWED_VALUES = [
        self::POI_LocalOcProjectCreateV30DeliveryGoal,
        self::PRODUCT_LocalOcProjectCreateV30DeliveryGoal,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30DeliveryGoal', $value));
        }
        return (string) $value;
    }
}
