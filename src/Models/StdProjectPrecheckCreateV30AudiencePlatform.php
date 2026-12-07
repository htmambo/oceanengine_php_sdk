<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30AudiencePlatform
{
    public const ANDROID_StdProjectPrecheckCreateV30AudiencePlatform = 'ANDROID';
    public const HARMONY_StdProjectPrecheckCreateV30AudiencePlatform = 'HARMONY';
    public const IOS_StdProjectPrecheckCreateV30AudiencePlatform = 'IOS';

    public const ALLOWED_VALUES = [
        self::ANDROID_StdProjectPrecheckCreateV30AudiencePlatform,
        self::HARMONY_StdProjectPrecheckCreateV30AudiencePlatform,
        self::IOS_StdProjectPrecheckCreateV30AudiencePlatform,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30AudiencePlatform', $value));
        }
        return (string) $value;
    }
}
