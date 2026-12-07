<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30DeliveryPoiMode
{
    public const ALL_LocalOcProjectCreateV30DeliveryPoiMode = 'ALL';
    public const PART_LocalOcProjectCreateV30DeliveryPoiMode = 'PART';

    public const ALLOWED_VALUES = [
        self::ALL_LocalOcProjectCreateV30DeliveryPoiMode,
        self::PART_LocalOcProjectCreateV30DeliveryPoiMode,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30DeliveryPoiMode', $value));
        }
        return (string) $value;
    }
}
