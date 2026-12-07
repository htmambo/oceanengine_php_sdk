<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectUpdateV30AudienceAutoExtendTargets
{
    public const OFF_LocalOcProjectUpdateV30AudienceAutoExtendTargets = 'OFF';
    public const ON_LocalOcProjectUpdateV30AudienceAutoExtendTargets = 'ON';

    public const ALLOWED_VALUES = [
        self::OFF_LocalOcProjectUpdateV30AudienceAutoExtendTargets,
        self::ON_LocalOcProjectUpdateV30AudienceAutoExtendTargets,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectUpdateV30AudienceAutoExtendTargets', $value));
        }
        return (string) $value;
    }
}
