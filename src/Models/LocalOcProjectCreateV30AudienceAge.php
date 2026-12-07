<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class LocalOcProjectCreateV30AudienceAge
{
    public const AGE_ABOVE_50_LocalOcProjectCreateV30AudienceAge = 'AGE_ABOVE_50';
    public const AGE_ABOVE_60_LocalOcProjectCreateV30AudienceAge = 'AGE_ABOVE_60';
    public const AGE_BETWEEN_18_19_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_18_19';
    public const AGE_BETWEEN_18_23_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_18_23';
    public const AGE_BETWEEN_20_23_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_20_23';
    public const AGE_BETWEEN_24_30_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_24_30';
    public const AGE_BETWEEN_31_35_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_31_35';
    public const AGE_BETWEEN_31_40_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_31_40';
    public const AGE_BETWEEN_36_40_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_36_40';
    public const AGE_BETWEEN_41_45_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_41_45';
    public const AGE_BETWEEN_41_49_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_41_49';
    public const AGE_BETWEEN_46_50_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_46_50';
    public const AGE_BETWEEN_51_55_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_51_55';
    public const AGE_BETWEEN_56_59_LocalOcProjectCreateV30AudienceAge = 'AGE_BETWEEN_56_59';

    public const ALLOWED_VALUES = [
        self::AGE_ABOVE_50_LocalOcProjectCreateV30AudienceAge,
        self::AGE_ABOVE_60_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_18_19_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_18_23_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_20_23_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_24_30_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_31_35_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_31_40_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_36_40_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_41_45_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_41_49_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_46_50_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_51_55_LocalOcProjectCreateV30AudienceAge,
        self::AGE_BETWEEN_56_59_LocalOcProjectCreateV30AudienceAge,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum LocalOcProjectCreateV30AudienceAge', $value));
        }
        return (string) $value;
    }
}
