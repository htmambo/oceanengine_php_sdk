<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30AudienceAutoExtendTargets
{
    public const OFF_LocalOcProjectCreateV30AudienceAutoExtendTargets = 'OFF';
    public const ON_LocalOcProjectCreateV30AudienceAutoExtendTargets = 'ON';

    public const ALLOWED_VALUES = [
        self::OFF_LocalOcProjectCreateV30AudienceAutoExtendTargets,
        self::ON_LocalOcProjectCreateV30AudienceAutoExtendTargets,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30AudienceAutoExtendTargets', $value));
        }
        return (string) $value;
    }
}
