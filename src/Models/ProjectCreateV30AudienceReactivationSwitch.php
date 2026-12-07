<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class ProjectCreateV30AudienceReactivationSwitch
{
    public const OFF_ProjectCreateV30AudienceReactivationSwitch = 'OFF';
    public const ON_ProjectCreateV30AudienceReactivationSwitch = 'ON';

    public const ALLOWED_VALUES = [
        self::OFF_ProjectCreateV30AudienceReactivationSwitch,
        self::ON_ProjectCreateV30AudienceReactivationSwitch,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum ProjectCreateV30AudienceReactivationSwitch', $value));
        }
        return (string) $value;
    }
}
