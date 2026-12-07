<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30AudienceGender
{
    public const FEMALE_LocalOcProjectCreateV30AudienceGender = 'FEMALE';
    public const MALE_LocalOcProjectCreateV30AudienceGender = 'MALE';
    public const NONE_LocalOcProjectCreateV30AudienceGender = 'NONE';

    public const ALLOWED_VALUES = [
        self::FEMALE_LocalOcProjectCreateV30AudienceGender,
        self::MALE_LocalOcProjectCreateV30AudienceGender,
        self::NONE_LocalOcProjectCreateV30AudienceGender,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30AudienceGender', $value));
        }
        return (string) $value;
    }
}
