<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30TrackUrlSettingTrackUrlType
{
    public const CUSTOM_StdProjectPrecheckCreateV30TrackUrlSettingTrackUrlType = 'CUSTOM';
    public const GROUP_ID_StdProjectPrecheckCreateV30TrackUrlSettingTrackUrlType = 'GROUP_ID';

    public const ALLOWED_VALUES = [
        self::CUSTOM_StdProjectPrecheckCreateV30TrackUrlSettingTrackUrlType,
        self::GROUP_ID_StdProjectPrecheckCreateV30TrackUrlSettingTrackUrlType,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30TrackUrlSettingTrackUrlType', $value));
        }
        return (string) $value;
    }
}
