<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectCreateV30AudienceReactivationSwitch
{
    public const OFF_StdProjectCreateV30AudienceReactivationSwitch = 'OFF';
    public const ON_StdProjectCreateV30AudienceReactivationSwitch = 'ON';

    public const ALLOWED_VALUES = [
        self::OFF_StdProjectCreateV30AudienceReactivationSwitch,
        self::ON_StdProjectCreateV30AudienceReactivationSwitch,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectCreateV30AudienceReactivationSwitch', $value));
        }
        return (string) $value;
    }
}
