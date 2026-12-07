<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class ProjectListV30DataListAudienceReactivationSwitch
{
    public const OFF_ProjectListV30DataListAudienceReactivationSwitch = 'OFF';
    public const ON_ProjectListV30DataListAudienceReactivationSwitch = 'ON';

    public const ALLOWED_VALUES = [
        self::OFF_ProjectListV30DataListAudienceReactivationSwitch,
        self::ON_ProjectListV30DataListAudienceReactivationSwitch,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum ProjectListV30DataListAudienceReactivationSwitch', $value));
        }
        return (string) $value;
    }
}
