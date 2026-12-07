<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectUpdateV30ScheduleType
{
    public const DAILY_DELIVERY_DURATION_LocalOcProjectUpdateV30ScheduleType = 'DAILY_DELIVERY_DURATION';
    public const FROM_NOW_ON_LocalOcProjectUpdateV30ScheduleType = 'FROM_NOW_ON';
    public const START_TO_END_LocalOcProjectUpdateV30ScheduleType = 'START_TO_END';

    public const ALLOWED_VALUES = [
        self::DAILY_DELIVERY_DURATION_LocalOcProjectUpdateV30ScheduleType,
        self::FROM_NOW_ON_LocalOcProjectUpdateV30ScheduleType,
        self::START_TO_END_LocalOcProjectUpdateV30ScheduleType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectUpdateV30ScheduleType', $value));
        }
        return (string) $value;
    }
}
