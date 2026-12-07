<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudienceCarrierRegionOptimize
{
    public const OFF_StdProjectPrecheckCreateV30AudienceCarrierRegionOptimize = 'OFF';
    public const ON_StdProjectPrecheckCreateV30AudienceCarrierRegionOptimize = 'ON';

    public const ALLOWED_VALUES = [
        self::OFF_StdProjectPrecheckCreateV30AudienceCarrierRegionOptimize,
        self::ON_StdProjectPrecheckCreateV30AudienceCarrierRegionOptimize,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudienceCarrierRegionOptimize', $value));
        }
        return (string) $value;
    }
}
