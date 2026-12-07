<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30BidType
{
    public const MAX_CONVERSION_LocalOcProjectCreateV30BidType = 'MAX_CONVERSION';
    public const STABILIZE_COSTS_LocalOcProjectCreateV30BidType = 'STABILIZE_COSTS';

    public const ALLOWED_VALUES = [
        self::MAX_CONVERSION_LocalOcProjectCreateV30BidType,
        self::STABILIZE_COSTS_LocalOcProjectCreateV30BidType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30BidType', $value));
        }
        return (string) $value;
    }
}
