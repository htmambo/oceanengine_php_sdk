<?php

declare(strict_types=1);

namespace Oceanengine\Models;

final class StdProjectPrecheckCreateV30ProjectMaterialsCarouselMaterialListVideoHpVisibility
{
    public const ALWAYS_VISIBLE_StdProjectPrecheckCreateV30ProjectMaterialsCarouselMaterialListVideoHpVisibility = 'ALWAYS_VISIBLE';
    public const HIDE_VIDEO_ON_HP_StdProjectPrecheckCreateV30ProjectMaterialsCarouselMaterialListVideoHpVisibility = 'HIDE_VIDEO_ON_HP';

    public const ALLOWED_VALUES = [
        self::ALWAYS_VISIBLE_StdProjectPrecheckCreateV30ProjectMaterialsCarouselMaterialListVideoHpVisibility,
        self::HIDE_VIDEO_ON_HP_StdProjectPrecheckCreateV30ProjectMaterialsCarouselMaterialListVideoHpVisibility,
    ];

    public static function isValid(string $value): bool
    {
        return in_array($value, self::ALLOWED_VALUES, true);
    }

    public static function fromValue(string $value): string
    {
        if (!self::isValid($value)) {
            throw new \InvalidArgumentException(sprintf('Invalid value %s for enum StdProjectPrecheckCreateV30ProjectMaterialsCarouselMaterialListVideoHpVisibility', $value));
        }
        return (string) $value;
    }
}
